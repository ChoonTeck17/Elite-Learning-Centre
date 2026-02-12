<?php
// app/Models/Enrollment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [
        'student_id',
        'program_id',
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
        'start_date',
        'end_date',
        'status',
        'payment_status',
        'monthly_fee',
        'notes',
        'rejection_reason',
        'reviewed_at',
        'reviewed_by',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'monthly_fee' => 'decimal:2',
        'reviewed_at' => 'datetime',
    ];

    // Relationships
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    // public function reviewer()
    // {
    //     return $this->belongsTo(User::class, 'reviewed_by');
    // }

    public function getStatusLabel()
    {
        return match($this->status) {
            'new' => 'New Application',
            'reviewing' => 'Under Review',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'active' => 'Active Student',
            'completed' => 'Completed',
            'dropped' => 'Dropped',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColor()
    {
        return match($this->status) {
            'new' => 'info',
            'reviewing' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
            'active' => 'primary',
            'completed' => 'success',
            'dropped' => 'gray',
            default => 'gray',
        };
    }

    public function getPaymentStatusLabel()
    {
        return match($this->payment_status) {
            'pending' => 'Payment Pending',
            'paid' => 'Paid',
            'overdue' => 'Overdue',
            'partial' => 'Partially Paid',
            'waived' => 'Fee Waived',
            default => ucfirst($this->payment_status),
        };
    }
}