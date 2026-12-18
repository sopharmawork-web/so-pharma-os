<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable {
 protected $guarded=['id','role','department_id','active'];
 protected $hidden=['password','remember_token'];
 protected function casts(): array {return ['active'=>'boolean','password'=>'hashed'];}
}
