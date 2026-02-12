<?php
// app/Livewire/EnrollmentForm.php

namespace App\Livewire;

use App\Models\Enrollment;
use App\Models\Program;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class EnrollmentForm extends Component
{
    public $success = false;
    public $program_id;
    public $student_name = '';
    public $date_of_birth = '';
    public $grade_level = '';
    public $mobile = '';
    public $email = '';
    public $parent_name = '';
    public $parent_email = '';
    public $parent_phone = '';
    public $address = '';
    public $emergency_contact = '';

    protected $rules = [
        'program_id' => 'required|exists:programs,id',
        'student_name' => 'required|min:3',
        'date_of_birth' => 'nullable|date',
        'grade_level' => 'required',
        'mobile' => 'required|digits:10',
        'email' => 'required|email',
        'parent_name' => 'required|min:3',
        'parent_email' => 'nullable|email',
        'parent_phone' => 'required|min:10',
        'address' => 'nullable',
        'emergency_contact' => 'nullable',
    ];

    public function mount($program_id = null, $name = null)
    {
        $this->program_id = $program_id;
        Log::debug('EnrollmentForm mounted', [
            'program_id' => $program_id,
            'name' => $name,
        ]);
    }

    public function submit()
    {
        Log::info('Enrollment form submitted');
        $this->validate();
        Log::debug('Enrollment validation passed', [
            'program_id' => $this->program_id,
            'student_name' => $this->student_name,
            'grade_level' => $this->grade_level,
        ]);
        // Get program details
        $program = Program::find($this->program_id);

        // Create ONLY enrollment (no student yet!)
        Enrollment::create([
            // No student_id yet - it's null!
            'student_id' => null,
            'program_id' => $this->program_id,
            
            // Store student data in enrollment
            'student_name' => $this->student_name,
            'date_of_birth' => $this->date_of_birth,
            'grade_level' => $this->grade_level,
            'mobile' => $this->mobile,
            'email' => $this->email,
            'parent_name' => $this->parent_name,
            'parent_email' => $this->parent_email,
            'parent_phone' => $this->parent_phone,
            'address' => $this->address,
            'emergency_contact' => $this->emergency_contact,
            
            // Enrollment details
            'start_date' => null,
            'status' => 'new',
            'payment_status' => 'pending',
            'monthly_fee' => $program->price,
        ]);

        $this->success = true;
        $this->reset(['student_name', 'date_of_birth', 'grade_level', 'parent_name', 'parent_email', 'parent_phone', 'address', 'emergency_contact']);
    }

    public function render()
    {
        $programs = Program::where('status', true)->orderBy('name')->get();
        $selectedProgram = $this->program_id ? Program::find($this->program_id) : null;

        return view('livewire.enrollment-form', [
            'programs' => $programs,
            'selectedProgram' => $selectedProgram,
        ]);
    }
}