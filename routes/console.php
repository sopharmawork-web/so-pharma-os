<?php
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
Artisan::command('sopharma:create-admin',function(){
 $email=$this->ask('CEO email');$name=$this->ask('CEO name');$password=$this->secret('Password (12+ characters)');
 $v=Validator::make(compact('email','name','password'),['email'=>'required|email|max:255|unique:users,email','name'=>'required|string|max:255','password'=>'required|string|min:12|max:72']);
 if($v->fails()){$this->error($v->errors()->first());return 1;}
 DB::table('users')->insert(['name'=>$name,'email'=>$email,'password'=>Hash::make($password),'role'=>'ceo','active'=>true,'created_at'=>now(),'updated_at'=>now()]);
 $this->info('CEO account created');return 0;
});

Artisan::command('sopharma:automation',function(){$this->info('Notifications: '.(new \App\Services\AutomationEngine)->run());});
\Illuminate\Support\Facades\Schedule::command('sopharma:automation')->everyFifteenMinutes()->withoutOverlapping();

Artisan::command('sopharma:recurring',function(){$this->info('Generated: '.(new \App\Services\RecurringTaskService)->run());});
\Illuminate\Support\Facades\Schedule::command('sopharma:recurring')->everyMinute()->withoutOverlapping();

Artisan::command('sopharma:email-notifications',function(){$this->info('SMTP accepted: '.(new \App\Services\NotificationEmailService)->run());});
\Illuminate\Support\Facades\Schedule::command('sopharma:email-notifications')->everyFiveMinutes()->withoutOverlapping();
