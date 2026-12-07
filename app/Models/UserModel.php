<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $fillable = [
    'nama',
    'email',
    'password',
    'role',
];

protected $hidden = [
    'password',
    'remember_token',
];
}
