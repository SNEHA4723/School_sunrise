<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Teacher extends  Authenticatable
{
    
      use Notifiable;
     use HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'qualification', 'photo','gender','address','join_date','password'
    ];
}
