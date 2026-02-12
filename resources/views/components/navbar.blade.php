<nav class="sticky top-0 z-50 bg-white/80 backdrop-blur border-b">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-extrabold tracking-tight text-indigo-600">
            {{ $title ?? 'Elite Learning Centre' }}
        </h1>

        <div class="hidden md:flex space-x-12 font-medium">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('programs') }}">Programs</a>
            <a href="{{ route('about') }}">About Us</a>
            <a href="{{ route('faq') }}">Faq</a>
            <a href="{{ route('contact') }}">Contact Us</a>
        </div>

    </div>
</nav>

