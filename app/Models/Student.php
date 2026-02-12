<?php
// app/Models/Student.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_name',
        'date_of_birth',
        'grade_level',
        'mobile',
        'email',
        'parent_name',
        'parent_email',
        'parent_phone',
        'address',
        'emergency_contact',
        'status',
        'enrolled_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'enrolled_at' => 'date',
    ];

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function programs()
    {
        return $this->belongsToMany(Program::class, 'enrollments');
    }
}