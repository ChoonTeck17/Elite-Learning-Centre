<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us | Elite Learning Centre</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-slate-50 text-slate-800">

    <x-navbar/>

    <!-- Header with animated gradient -->
    <section class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-700 text-white overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_50%,rgba(255,255,255,0.1),transparent_50%)]"></div>
        <div class="relative max-w-7xl mx-auto px-6 py-32 text-center">
            <div class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-semibold mb-6">
                🎓 Education Excellence Since 2014
            </div>
            <h2 class="text-5xl md:text-6xl font-extrabold mb-6 leading-tight">Who We Are</h2>
            <p class="text-xl opacity-95 max-w-2xl mx-auto leading-relaxed">
                We help students understand, not memorise — and turn confidence into results.
            </p>
        </div>
    </section>

    <!-- Story with improved layout -->
    <section class="py-24 relative">
        <div class="absolute top-0 left-0 w-72 h-72 bg-indigo-100 rounded-full blur-3xl opacity-30 -translate-x-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-100 rounded-full blur-3xl opacity-30 translate-x-1/2"></div>
        
        <div class="relative max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
            <div class="space-y-6">
                <div class="inline-block px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm font-semibold">
                    Our Journey
                </div>
                <h3 class="text-4xl font-bold leading-tight">Building Brighter Futures Together</h3>
                <p class="text-slate-600 text-lg leading-relaxed">
                    Elite Learing Centre was founded with a simple belief: every student can succeed
                    with the right guidance and learning environment.
                </p>
                <p class="text-slate-600 text-lg leading-relaxed">
                    Our tutors focus on concept mastery, exam strategies, and personal progress —
                    not just finishing the syllabus.
                </p>
                <div class="pt-4">
                    <div class="inline-flex items-center gap-2 text-indigo-600 font-semibold">
                        <span class="w-12 h-0.5 bg-indigo-600"></span>
                        Trusted by families across Malaysia
                    </div>
                </div>
            </div>

            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-3xl transform rotate-3"></div>
                <div class="relative bg-white rounded-2xl shadow-2xl p-10 transform -rotate-1 hover:rotate-0 transition-transform duration-300">
                    <h4 class="font-bold text-2xl mb-6 text-slate-900">What We Believe In</h4>
                    <ul class="space-y-5">
                        <li class="flex items-start gap-3 text-slate-700">
                            <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold text-sm">✓</span>
                            <span class="leading-relaxed">Learning should be clear and structured</span>
                        </li>
                        <li class="flex items-start gap-3 text-slate-700">
                            <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold text-sm">✓</span>
                            <span class="leading-relaxed">Small improvements lead to big results</span>
                        </li>
                        <li class="flex items-start gap-3 text-slate-700">
                            <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold text-sm">✓</span>
                            <span class="leading-relaxed">Confidence matters as much as grades</span>
                        </li>
                        <li class="flex items-start gap-3 text-slate-700">
                            <span class="flex-shrink-0 w-6 h-6 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold text-sm">✓</span>
                            <span class="leading-relaxed">Every student learns differently</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats with enhanced design -->
    <section class="relative bg-slate-900 py-24 text-white overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(99,102,241,0.15),transparent_70%)]"></div>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl"></div>
        
        <div class="relative max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h3 class="text-3xl md:text-4xl font-bold mb-4">Our Impact in Numbers</h3>
                <p class="text-slate-400 text-lg">Results that speak for themselves</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="text-center group">
                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-10 hover:bg-white/10 transition-all duration-300 hover:scale-105">
                        <p class="text-6xl font-extrabold bg-gradient-to-br from-indigo-400 to-purple-400 bg-clip-text text-transparent mb-3">500+</p>
                        <p class="text-xl font-semibold text-white mb-2">Students Guided</p>
                        <p class="text-slate-400 text-sm">Across all levels and subjects</p>
                    </div>
                </div>
                
                <div class="text-center group">
                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-10 hover:bg-white/10 transition-all duration-300 hover:scale-105">
                        <p class="text-6xl font-extrabold bg-gradient-to-br from-indigo-400 to-purple-400 bg-clip-text text-transparent mb-3">10+</p>
                        <p class="text-xl font-semibold text-white mb-2">Years of Experience</p>
                        <p class="text-slate-400 text-sm">Proven track record</p>
                    </div>
                </div>
                
                <div class="text-center group">
                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-10 hover:bg-white/10 transition-all duration-300 hover:scale-105">
                        <p class="text-6xl font-extrabold bg-gradient-to-br from-indigo-400 to-purple-400 bg-clip-text text-transparent mb-3">90%</p>
                        <p class="text-xl font-semibold text-white mb-2">Grade Improvement</p>
                        <p class="text-slate-400 text-sm">Within first 6 months</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-footer/>

</body>
</html>