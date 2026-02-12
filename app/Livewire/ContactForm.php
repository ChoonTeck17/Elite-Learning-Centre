<?php

namespace App\Livewire;

use App\Models\Enquiry;
use Livewire\Component;
use App\Models\Program;

class ContactForm extends Component
{
    public $name = '';
    public $email = '';
    public $phone = '';
    public $interest = '';
    public $message = '';
    public $success = false; 
    
    protected $rules =[
        'name' => 'required|min:3',
        'email' => 'required|email',
        'phone' => 'nullable|min:10',
        'interest' => 'required',
        'message' => 'required|min:2',
    ];

    protected $messages = [
        'name.required' => 'Please enter your name',
        'name.min' => 'Name must be at least 3 characters',
        'email.required' => 'Please enter your email',
        'email.email' => 'Please enter a valid email address',
        'interest.required' => 'Please select an interest',
        'message.required' => 'Please enter your message',
        'message.min' => 'Message must be at least 10 characters',
    ];

    public function submit(){
        $this->validate();

        Enquiry::create([
            'name' =>$this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'interest' => $this->interest,
            'message' => $this->message,
        ]);

        $this->success = true;
        $this->reset(['name','email','phone','message']);
    }

    public function render(){
        $programs = Program::where('status', true)
            ->orderBy('name')
            ->get(['id','name']);

        return view ('livewire.contact-form',[
            'programs' => $programs
        ]);
    }
}
