{{-- resources/views/enrollment.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Enrollment | Elite Learning Centre</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="bg-gray-50">
    <x-navbar/>

    <section class="py-12">
        @livewire('enrollment-form', ['program_id' => request()->query('program')])
    </section>

    <x-footer />

    @livewireScripts
</body>
</html>