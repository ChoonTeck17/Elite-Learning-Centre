<?php
// app/Models/Program.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'name',
        'description',
        'subject_type',
        'duration',
        'price',
        'status',
        'class_type',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'status' => 'boolean',
    ];

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments');
    }

    public function getIcon()
    {
        $iconClasses = [
            'Computer Science' => 'fa-solid fa-code',
            'System Design' => 'fa-solid fa-cube',
            'Accounting' => 'fa-solid fa-calculator',
            'Business Studies' => 'fa-solid fa-briefcase',
        ];

        return $iconClasses[$this->subject_type] ?? 'fa-solid fa-book';
    }
}
