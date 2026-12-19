<?php
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if(config('database.default')!=='mysql'||config('database.connections.mysql.database')!=='sopharma_ci')throw new RuntimeException('Dedicated MySQL CI database required');
$db=Illuminate\Support\Facades\DB::connection();
$dept=$db->table('departments')->insertGetId(['name_ar'=>'اختبار','name_en'=>'Concurrency']);
$config=config('database.connections.mysql');
$connect=fn()=>new PDO('mysql:host='.$config['host'].';port='.$config['port'].';dbname='.$config['database'].';charset=utf8mb4',$config['username'],$config['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
foreach(['clients','partners'] as $table){
 $name='Race '.$table;
 $key=hash('sha256',json_encode([strtolower($name),'egypt',$table==='partners'?'factory':''],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
 $columns=$table==='clients'?'name,country,identity_key,department_id':'name,country,identity_key,type';
 $values=[$name,'Egypt',$key,$table==='clients'?$dept:'factory'];
 $sql="INSERT INTO $table ($columns) VALUES (?,?,?,?)";
 $a=$connect();$a->beginTransaction();$a->prepare($sql)->execute($values);
 $pid=pcntl_fork();
 if($pid===-1)throw new RuntimeException('fork failed');
 if($pid===0){
  try{$b=$connect();$b->exec('SET SESSION innodb_lock_wait_timeout=10');$b->prepare($sql)->execute($values);exit(2);}
  catch(PDOException $e){exit(($e->errorInfo[1]??0)===1062?0:3);}
 }
 usleep(500000);
 $a->commit();
 pcntl_waitpid($pid,$status);
 if(!pcntl_wifexited($status)||pcntl_wexitstatus($status)!==0)throw new RuntimeException("Concurrent duplicate not rejected: $table");
 $verify=$connect();
 $stmt=$verify->prepare("SELECT COUNT(*) FROM $table WHERE identity_key=?");$stmt->execute([$key]);
 if((int)$stmt->fetchColumn()!==1)throw new RuntimeException("Unexpected row count: $table");
 try{$bad=$values;$bad[2]=null;$verify->prepare($sql)->execute($bad);throw new RuntimeException("NULL identity accepted: $table");}
 catch(PDOException $e){if(($e->errorInfo[1]??0)!==1048)throw $e;}
 echo "$table: concurrent duplicate rejected; exactly one row; NULL rejected\n";
}
