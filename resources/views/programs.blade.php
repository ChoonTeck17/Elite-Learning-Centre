{{-- resources/views/programs.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Programs | Elite Learning Centre</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800">

    <x-navbar/>

    <section class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-700 text-white overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_50%,rgba(255,255,255,0.1),transparent_50%)]"></div>
        <div class="relative max-w-7xl mx-auto px-6 py-32 text-center">
            <div class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-semibold mb-6">
                📚 Expertly Crafted Curriculum
            </div>
            <h2 class="text-5xl md:text-6xl font-extrabold mb-6 leading-tight">
                Our Academic Programs
            </h2>
            <p class="text-xl opacity-95 max-w-2xl mx-auto leading-relaxed">
                Carefully designed programs to help students excel in core subjects
                and achieve outstanding academic results.
            </p>
        </div>
    </section>

    <section class="py-24 relative">
        <div class="absolute top-0 left-0 w-96 h-96 bg-indigo-100 rounded-full blur-3xl opacity-30 -translate-x-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-100 rounded-full blur-3xl opacity-30 translate-x-1/2"></div>
        
        <div class="relative max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h3 class="text-3xl md:text-4xl font-bold mb-4">Choose Your Path to Success</h3>
                <p class="text-slate-600 text-lg max-w-2xl mx-auto">
                    Each program is structured to build confidence and mastery step by step
                </p>
            </div>

            @if($programs->isEmpty())
                <div class="text-center py-20">
                    <p class="text-slate-600 text-xl">No programs available at the moment.</p>
                    <p class="text-slate-500 mt-2">Please check back later!</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($programs as $program)
                        <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border-2 border-transparent hover:border-indigo-200">
                            <div class="flex items-start justify-between mb-4">
                                <span class="inline-block text-sm font-semibold text-indigo-600 bg-indigo-100 px-3 py-1 rounded-full">
                                    {{ $program->class_type ?? 'Program' }}
                                </span>
                                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-300">
                                    <i class="{{ $program->getIcon() }}"></i>
                                </div>
                            </div>

                            <h3 class="text-2xl font-bold mb-3 group-hover:text-600 transition-colors">
                                {{ $program->name }}
                            </h3>

                            <p class="text-slate-600 mb-6 leading-relaxed">
                                {{ Str::limit($program->subject_type) }}
                            </p>

                            <div class="mb-6 pt-4 border-t border-slate-100">
                                <div class="flex items-baseline gap-2 mb-4">
                                    <span class="text-3xl font-bold text-indigo-600">RM{{ number_format($program->price, 2) }}</span>
                                    <span class="text-slate-500">/month</span>
                                </div>
                                
                                <ul class="space-y-2 text-sm text-slate-600">
                                    <li class="flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 bg-indigo-600 rounded-full"></span>
                                        {{ $program->duration }}/Hours per Week
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 bg-indigo-600 rounded-full"></span>
                                        {{ $program->description, 120 }}
                                    </li>
                                    @if($program->schedule)
                                        <li class="flex items-center gap-2">
                                            <span class="w-1.5 h-1.5 bg-indigo-600 rounded-full"></span>
                                            {{ $program->schedule }}
                                        </li>
                                    @endif
                                </ul>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex gap-2">
                                <a href="{{ route('enrollment', ['program' => $program->id]) }}" 
                                   class="flex-1 text-center px-4 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl font-semibold hover:shadow-lg hover:scale-[1.02] transition-all duration-300">
                                    Enroll Now →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="py-20 bg-gradient-to-r from-indigo-50 to-purple-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h3 class="text-3xl font-bold mb-4">What Makes Our Programs Different</h3>
                <p class="text-slate-600 text-lg">Proven methods that drive real results</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl p-6 shadow-md">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center text-2xl mb-4">
                        👥
                    </div>
                    <h4 class="font-bold text-lg mb-2">Small Class Sizes</h4>
                    <p class="text-slate-600">Maximum 8 students per class for personalized attention</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-md">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center text-2xl mb-4">
                        📝
                    </div>
                    <h4 class="font-bold text-lg mb-2">Structured Materials</h4>
                    <p class="text-slate-600">Comprehensive notes and practice questions aligned with exams</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-md">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center text-2xl mb-4">
                        📊
                    </div>
                    <h4 class="font-bold text-lg mb-2">Progress Tracking</h4>
                    <p class="text-slate-600">Regular assessments and feedback to parents</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="relative bg-slate-900 py-24 text-white overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(99,102,241,0.15),transparent_70%)]"></div>
        <div class="relative max-w-4xl mx-auto px-6 text-center">
            <h3 class="text-4xl font-extrabold mb-6">
                Not Sure Which Program Fits You?
            </h3>
            <p class="text-xl mb-10 opacity-90 leading-relaxed">
                Contact us and our tutors will help you choose the right program.
            </p>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-3 bg-gradient-to-r from-indigo-600 to-purple-600 px-10 py-5 rounded-xl font-bold hover:shadow-2xl hover:scale-105 transition-all duration-300">
                Contact Us Today
                <span>→</span>
            </a>
            <p class="mt-6 text-sm text-slate-400">Free consultation • No obligation</p>
        </div>
    </section>

    <x-footer />

</body>
</html>