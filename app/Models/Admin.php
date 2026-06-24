<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Admin.php
class Admin extends Model
{
    protected $table = 'admin';
    public $timestamps = false;
    protected $fillable = ['name','email','password','otp','otp_expires_at'];
}

