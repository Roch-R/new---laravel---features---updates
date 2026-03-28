<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'middle_name',
        'email',
        'password',
        'phone_number',
        'date_of_birth',
        'gender',
        'course',
        'year_level',
        'address',
        'photo',
    ];

    protected $hidden = [
    'gmail_password',  // ← hides it from all API responses
];
}