{{-- resources/views/livewire/enrollment-form.blade.php --}}

<div class="max-w-4xl mx-auto p-6">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <h2 class="text-3xl font-bold mb-2">Student Enrollment Form</h2>
        <p class="text-gray-600 mb-8">Please fill in all required fields to enroll</p>

        <form wire:submit.prevent="submit" class="space-y-6">
            
            {{-- Program Selection --}}
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Select Program *</label>
                <select 
                    wire:model.live="program_id"
                    class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none @error('program_id') border-red-500 @enderror"
                >
                    <option value="">Choose a program...</option>
                    @foreach($programs as $program)
                        <option value="{{ $program->id }}">
                            {{ $program->name }} - RM{{ number_format($program->price, 2) }}/month
                        </option>
                    @endforeach
                </select>
                @error('program_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @if($selectedProgram)
                <div class="p-4 bg-indigo-50 rounded-xl">
                    <p class="font-semibold text-indigo-900">{{ $selectedProgram->name }}</p>
                    <p class="text-sm text-indigo-700">{{ $selectedProgram->description }}</p>
                    <p class="text-sm text-indigo-700 mt-2">
                        <span class="font-semibold">Fee:</span> RM{{ number_format($selectedProgram->price, 2) }}/month
                    </p>
                </div>
            @endif

            {{-- Student Information --}}
            <div class="border-t pt-6">
                <h3 class="text-xl font-bold mb-4">Student Information</h3>
                
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Student Name *</label>
                        <input 
                            type="text" 
                            wire:model="student_name"
                            placeholder="Full name"
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none @error('student_name') border-red-500 @enderror"
                        >
                        @error('student_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Date of Birth</label>
                        <input 
                            type="date" 
                            wire:model="date_of_birth"
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none @error('date_of_birth') border-red-500 @enderror"
                        >
                        @error('date_of_birth')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Mobile Phone</label>
                        <input 
                            type="number" 
                            wire:model="mobile"
                            placeholder="Enter mobile phone"
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none @error('mobile') border-red-500 @enderror"
                        >
                        @error('mobile')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Email</label>
                        <input 
                            type="email" 
                            wire:model="email"
                            placeholder="Enter own email"
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none @error('mobile') border-red-500 @enderror"
                        >
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block mb-2 font-semibold text-gray-700">Current Grade Level *</label>
                    <select 
                        wire:model="grade_level"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none @error('grade_level') border-red-500 @enderror"
                    >
                        <option value="">Select grade...</option>
                        <option value="SPM Graduate">SPM Graduate</option>
                        <option value="STPM Graduate">STPM Graduate</option>
                    </select>
                    @error('grade_level')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Parent/Guardian Information --}}
            <div class="border-t pt-6">
                <h3 class="text-xl font-bold mb-4">Parent/Guardian Information</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Parent/Guardian Name *</label>
                        <input 
                            type="text" 
                            wire:model="parent_name"
                            placeholder="Full name"
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none @error('parent_name') border-red-500 @enderror"
                        >
                        @error('parent_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-2 font-semibold text-gray-700">Email</label>
                            <input 
                                type="email" 
                                wire:model="parent_email"
                                placeholder="email@example.com"
                                class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none @error('parent_email') border-red-500 @enderror"
                            >
                            @error('parent_email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-2 font-semibold text-gray-700">Phone *</label>
                            <input 
                                type="tel" 
                                wire:model="parent_phone"
                                placeholder="+60 12-345 6789"
                                class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none @error('parent_phone') border-red-500 @enderror"
                            >
                            @error('parent_phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Address</label>
                        <textarea 
                            wire:model="address"
                            rows="3"
                            placeholder="Home address"
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none resize-none @error('address') border-red-500 @enderror"
                        ></textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">Emergency Contact</label>
                        <input 
                            type="tel" 
                            wire:model="emergency_contact"
                            placeholder="+60 12-345 6789"
                            class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none @error('emergency_contact') border-red-500 @enderror"
                        >
                        @error('emergency_contact')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Submit Button --}}
            <button 
                type="submit"
                wire:loading.attr="disabled"
                wire:loading.class="opacity-50 cursor-not-allowed"
                class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-4 rounded-xl font-semibold hover:shadow-lg hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 disabled:hover:scale-100"
            >
                <span wire:loading.remove>Complete Enrollment →</span>
                <span wire:loading>Processing...</span>
            </button>
        </form>
    </div>
    <br><br>
    @if($success)
        <div class="mb-8 p-6 bg-green-50 border-2 border-green-200 rounded-xl">
            <div class="flex items-center gap-4 mb-4">
                <span class="text-4xl">✅</span>
                <div>
                    <p class="text-2xl font-bold text-green-800">Enrollment Submitted Successfully!</p>
                    <p class="text-green-700">We'll contact you within 24 hours to confirm your enrollment.</p>
                </div>
            </div>
        </div>
    @endif
</div>