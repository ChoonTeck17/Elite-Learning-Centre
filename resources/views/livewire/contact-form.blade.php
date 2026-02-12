{{-- resources/views/livewire/contact-form.blade.php --}}

<div>
    @if($success)
        <div class="mb-6 p-4 bg-green-50 border-2 border-green-200 rounded-xl">
            <div class="flex items-center gap-3">
                <span class="text-2xl">✅</span>
                <div>
                    <p class="font-bold text-green-800">Message Sent Successfully!</p>
                    <p class="text-green-700 text-sm">We'll get back to you within 24 hours.</p>
                </div>
            </div>
        </div>
    @endif

    <h4 class="text-2xl font-bold mb-2">Send us a Message</h4>
    <p class="text-slate-600 mb-8">We typically respond within 24 hours</p>
    
    <form wire:submit.prevent="submit" class="space-y-6">
        <div>
            <label class="block mb-2 font-semibold text-slate-700">Name *</label>
            <input 
                type="text" 
                wire:model="name"
                placeholder="Your full name"
                class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none transition-all duration-300 @error('name') border-red-500 @enderror"
            >
            @error('name') 
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-2 font-semibold text-slate-700">Email *</label>
            <input 
                type="email" 
                wire:model="email"
                placeholder="your.email@example.com"
                class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none transition-all duration-300 @error('email') border-red-500 @enderror"
            >
            @error('email') 
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-2 font-semibold text-slate-700">Phone (Optional)</label>
            <input 
                type="tel" 
                wire:model="phone"
                placeholder="+60 12-345 6789"
                class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none transition-all duration-300 @error('phone') border-red-500 @enderror"
            >
            @error('phone') 
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-2 font-semibold text-slate-700">Program of Interest (Optional)</label>
            <select 
                wire:model="interest"
                class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none transition-all duration-300"
            >
                <option value="">Select program...</option>
                @foreach ($programs as $program)
                    <option value="{{ $program->name }}">{{ $program->name }}</option>
                @endforeach
                <option value="General Enquiry">General Enquiry</option>
            </select>
        </div>

        <div>
            <label class="block mb-2 font-semibold text-slate-700">Message *</label>
            <textarea 
                wire:model="message"
                rows="4" 
                placeholder="Tell us about your inquiry..."
                class="w-full border-2 border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none resize-none transition-all duration-300 @error('message') border-red-500 @enderror"
            ></textarea>
            @error('message') 
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button 
            type="submit"
            wire:loading.attr="disabled"
            wire:loading.class="opacity-50 cursor-not-allowed"
            class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-4 rounded-xl font-semibold hover:shadow-lg hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 disabled:hover:scale-100"
        >
            <span wire:loading.remove>Send Message →</span>
            <span wire:loading>Sending...</span>
        </button>
    </form>
</div>