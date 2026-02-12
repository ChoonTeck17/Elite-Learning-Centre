<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Elite Learning Centre</title>
    @vite(['resources/css/app.css' ,'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800">

    <x-navbar title="Elite Learning Centre" />

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-br from-slate-50 via-indigo-50/30 to-purple-50/30">
        <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-200 rounded-full blur-3xl opacity-40"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-purple-200 rounded-full blur-3xl opacity-40"></div>
        
        <div class="relative max-w-7xl mx-auto px-6 py-32 grid md:grid-cols-2 gap-16 items-center">
            <div class="space-y-8">
                <div class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold bg-white shadow-sm text-indigo-600 rounded-full border border-indigo-100">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    Trusted by 500+ students
                </div>

                <h1 class="text-5xl md:text-6xl font-extrabold leading-tight">
                    Smarter Learning  
                    <span class="block mt-2 bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                        Starts Here
                    </span>
                </h1>

                <p class="text-xl text-slate-600 leading-relaxed max-w-xl">
                    Expert tuition for primary and secondary students.  
                    Build confidence, improve grades, and enjoy learning.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-4 rounded-xl font-semibold hover:shadow-xl hover:scale-105 transition-all duration-300">
                        Get Started
                        <span>→</span>
                    </a>
                    <a href="{{ route('programs') }}" class="inline-flex items-center gap-2 bg-white border-2 border-slate-200 px-8 py-4 rounded-xl font-semibold hover:border-indigo-600 hover:text-indigo-600 transition-all duration-300">
                        View Courses
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8 border-t border-slate-200">
                    <div>
                        <p class="text-3xl font-bold text-indigo-600">500+</p>
                        <p class="text-sm text-slate-600">Students</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-indigo-600">10+</p>
                        <p class="text-sm text-slate-600">Years</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-indigo-600">90%</p>
                        <p class="text-sm text-slate-600">Success Rate</p>
                    </div>
                </div>
            </div>

            <!-- Highlights Card -->
            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-3xl transform rotate-3"></div>
                <div class="relative bg-white rounded-2xl shadow-2xl p-10 transform -rotate-1 hover:rotate-0 transition-transform duration-300">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-2xl">
                            ⭐
                        </div>
                        <h3 class="text-2xl font-bold">This Month's Highlights</h3>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3 text-slate-700">
                            <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold text-sm">✓</span>
                            <span class="leading-relaxed">Small class size for personalized attention</span>
                        </li>
                        <li class="flex items-start gap-3 text-slate-700">
                            <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold text-sm">✓</span>
                            <span class="leading-relaxed">Weekly progress reports to parents</span>
                        </li>
                        <li class="flex items-start gap-3 text-slate-700">
                            <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold text-sm">✓</span>
                            <span class="leading-relaxed">Exam-focused materials and strategies</span>
                        </li>
                        <li class="flex items-start gap-3 text-slate-700">
                            <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold text-sm">✓</span>
                            <span class="leading-relaxed">Experienced and dedicated tutors</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses -->
    <section class="py-4 relative">
        <div class="absolute top-1/2 left-0 w-72 h-72 bg-indigo-100 rounded-full blur-3xl opacity-20"></div>
        
        <div class="relative max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <div class="inline-block px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-sm font-semibold mb-4">
                    Our Programs
                </div>
                <h3 class="text-4xl md:text-5xl font-bold mb-4">
                    Popular Courses
                </h3>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                    Comprehensive programs designed to help students excel
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Mathematics -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border-2 border-transparent hover:border-indigo-200">
                    <div class="flex items-center justify-between mb-6">
                        <div class="h-2 w-16 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full"></div>
                        <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-300">
                            🔢
                        </div>
                    </div>
                    <h4 class="text-2xl font-bold mb-3 group-hover:text-indigo-600 transition-colors">Mathematics</h4>
                    <p class="text-slate-600 mb-6 leading-relaxed">
                        Build strong foundations and master problem-solving techniques with structured guidance.
                    </p>
                    <div class="mb-6 pt-4 border-t border-slate-100">
                        <ul class="space-y-2 text-sm text-slate-600">
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-indigo-600 rounded-full"></span>
                                Primary & Secondary levels
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-indigo-600 rounded-full"></span>
                                Practice worksheets included
                            </li>
                        </ul>
                    </div>
                    <a href="#" class="inline-flex items-center gap-2 font-semibold text-indigo-600 group-hover:gap-3 transition-all duration-300">
                        Learn more 
                        <span class="group-hover:translate-x-1 transition-transform duration-300">→</span>
                    </a>
                </div>

                <!-- Science -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border-2 border-transparent hover:border-purple-200">
                    <div class="flex items-center justify-between mb-6">
                        <div class="h-2 w-16 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full"></div>
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-300">
                            🔬
                        </div>
                    </div>
                    <h4 class="text-2xl font-bold mb-3 group-hover:text-purple-600 transition-colors">Science</h4>
                    <p class="text-slate-600 mb-6 leading-relaxed">
                        Understand concepts clearly with structured lessons and practical examples.
                    </p>
                    <div class="mb-6 pt-4 border-t border-slate-100">
                        <ul class="space-y-2 text-sm text-slate-600">
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-purple-600 rounded-full"></span>
                                Physics, Chemistry, Biology
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-purple-600 rounded-full"></span>
                                Hands-on demonstrations
                            </li>
                        </ul>
                    </div>
                    <a href="#" class="inline-flex items-center gap-2 font-semibold text-indigo-600 group-hover:gap-3 transition-all duration-300">
                        Learn more 
                        <span class="group-hover:translate-x-1 transition-transform duration-300">→</span>
                    </a>
                </div>

                <!-- English -->
                <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border-2 border-transparent hover:border-pink-200">
                    <div class="flex items-center justify-between mb-6">
                        <div class="h-2 w-16 bg-gradient-to-r from-pink-600 to-rose-600 rounded-full"></div>
                        <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-300">
                            📚
                        </div>
                    </div>
                    <h4 class="text-2xl font-bold mb-3 group-hover:text-pink-600 transition-colors">English</h4>
                    <p class="text-slate-600 mb-6 leading-relaxed">
                        Improve grammar, writing, and comprehension skills with engaging activities.
                    </p>
                    <div class="mb-6 pt-4 border-t border-slate-100">
                        <ul class="space-y-2 text-sm text-slate-600">
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-pink-600 rounded-full"></span>
                                Reading & writing focus
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 bg-pink-600 rounded-full"></span>
                                Interactive lessons
                            </li>
                        </ul>
                    </div>
                    <a href="#" class="inline-flex items-center gap-2 font-semibold text-indigo-600 group-hover:gap-3 transition-all duration-300">
                        Learn more 
                        <span class="group-hover:translate-x-1 transition-transform duration-300">→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-20 bg-gradient-to-r from-indigo-50 to-purple-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h3 class="text-3xl md:text-4xl font-bold mb-4">Why Parents Choose Us</h3>
                <p class="text-slate-600 text-lg">Proven results and dedicated support</p>
            </div>
            <div class="grid md:grid-cols-4 gap-6">
                <div class="bg-white rounded-xl p-6 shadow-md text-center">
                    <div class="w-14 h-14 bg-indigo-100 rounded-lg flex items-center justify-center text-3xl mx-auto mb-4">
                        👥
                    </div>
                    <h4 class="font-bold mb-2">Small Classes</h4>
                    <p class="text-sm text-slate-600">Max 8 students per class</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-md text-center">
                    <div class="w-14 h-14 bg-indigo-100 rounded-lg flex items-center justify-center text-3xl mx-auto mb-4">
                        🎯
                    </div>
                    <h4 class="font-bold mb-2">Exam Focused</h4>
                    <p class="text-sm text-slate-600">Aligned with syllabus</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-md text-center">
                    <div class="w-14 h-14 bg-indigo-100 rounded-lg flex items-center justify-center text-3xl mx-auto mb-4">
                        👨‍🏫
                    </div>
                    <h4 class="font-bold mb-2">Expert Tutors</h4>
                    <p class="text-sm text-slate-600">Qualified & experienced</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-md text-center">
                    <div class="w-14 h-14 bg-indigo-100 rounded-lg flex items-center justify-center text-3xl mx-auto mb-4">
                        📊
                    </div>
                    <h4 class="font-bold mb-2">Progress Reports</h4>
                    <p class="text-sm text-slate-600">Weekly parent updates</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="relative bg-slate-900 py-24 text-white overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(99,102,241,0.15),transparent_70%)]"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl"></div>
        
        <div class="relative max-w-4xl mx-auto px-6 text-center">
            <h3 class="text-4xl md:text-5xl font-extrabold mb-6">
                Ready to Improve Your Results?
            </h3>
            <p class="text-xl mb-10 opacity-90 leading-relaxed max-w-2xl mx-auto">
                Join our tuition program and see real academic progress in just a few months.
            </p>
            <a href="{{ route('enrollment') }}" class="inline-flex items-center gap-3 bg-gradient-to-r from-indigo-600 to-purple-600 px-10 py-5 rounded-xl font-bold hover:shadow-2xl hover:scale-105 transition-all duration-300">
                Enroll Today
                <span>→</span>
            </a>
            <p class="mt-6 text-sm text-slate-400">Limited slots available • First trial class free</p>
        </div>
    </section>

    <x-footer />

</body>
</html>