<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable {
 use \Illuminate\Notifications\Notifiable;
 protected $guarded=['id','role','department_id','active'];
 protected $hidden=['password','remember_token'];
 protected function casts(): array {return ['active'=>'boolean','password'=>'hashed'];}
}
