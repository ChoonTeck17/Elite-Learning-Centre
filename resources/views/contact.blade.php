<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | Elite Learning Centre</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="bg-slate-50 text-slate-800">

    <x-navbar/>

    <section class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-700 text-white overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_50%,rgba(255,255,255,0.1),transparent_50%)]"></div>
        <div class="relative max-w-7xl mx-auto px-6 py-32 text-center">
            <div class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-semibold mb-6">
                💬 We're Here to Help
            </div>
            <h2 class="text-5xl md:text-6xl font-extrabold mb-6 leading-tight">Get in Touch</h2>
            <p class="text-xl opacity-95 max-w-2xl mx-auto leading-relaxed">
                Questions about our programs? We're happy to help.
            </p>
        </div>
    </section>

    <section class="py-24 relative">
        <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-100 rounded-full blur-3xl opacity-30 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-purple-100 rounded-full blur-3xl opacity-30 -translate-x-1/2"></div>
        
        <div class="relative max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-16">

            <div class="space-y-8">
                <div>
                    <div class="inline-block px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm font-semibold mb-4">
                        Contact Information
                    </div>
                    <h3 class="text-4xl font-bold mb-4 leading-tight">Let's Start a Conversation</h3>
                    <p class="text-slate-600 text-lg leading-relaxed">
                        Reach out to us anytime. Our team will respond as soon as possible.
                    </p>
                </div>

                <div class="space-y-6">
                    <div class="flex items-start gap-4 group">
                        <div class="flex-shrink-0 w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                            <span class="text-xl">📧</span>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900 mb-1">Email</p>
                            <a href="mailto:info@PTMD.com" class="text-slate-600 hover:text-indigo-600 transition-colors">
                                info@PTMD.com
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 group">
                        <div class="flex-shrink-0 w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                            <span class="text-xl">📱</span>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900 mb-1">Phone</p>
                            <a href="tel:+60123456789" class="text-slate-600 hover:text-indigo-600 transition-colors">
                                +60 12-345 6789
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 group">
                        <div class="flex-shrink-0 w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                            <span class="text-xl">📍</span>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900 mb-1">Location</p>
                            <p class="text-slate-600">Kuala Lumpur, Malaysia</p>
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-200">
                    <p class="text-slate-600 mb-4 font-medium">Follow Us</p>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 bg-slate-200 hover:bg-indigo-600 hover:text-white rounded-lg flex items-center justify-center transition-all duration-300 hover:scale-110">
                            <span class="font-bold">f</span>
                        </a>
                        <a href="#" class="w-10 h-10 bg-slate-200 hover:bg-indigo-600 hover:text-white rounded-lg flex items-center justify-center transition-all duration-300 hover:scale-110">
                            <span class="font-bold">in</span>
                        </a>
                        <a href="#" class="w-10 h-10 bg-slate-200 hover:bg-indigo-600 hover:text-white rounded-lg flex items-center justify-center transition-all duration-300 hover:scale-110">
                            <span class="font-bold">ig</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-3xl transform rotate-2"></div>
                <div class="relative bg-white rounded-2xl shadow-2xl p-8 md:p-10 transform -rotate-1 hover:rotate-0 transition-transform duration-300">
                    @livewire('contact-form')
                </div>
            </div>

        </div>
    </section>

    <section class="py-16 bg-gradient-to-r from-indigo-50 to-purple-50">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm mb-4">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-sm font-semibold text-slate-700">We're online now</span>
            </div>
            <h3 class="text-2xl font-bold mb-3">Need Immediate Assistance?</h3>
            <p class="text-slate-600 mb-6">
                Call us directly at <a href="tel:+60123456789" class="text-indigo-600 font-semibold hover:underline">+60 12-345 6789</a> during business hours
            </p>
            <p class="text-sm text-slate-500">Monday - Saturday: 9:00 AM - 6:00 PM MYT</p>
        </div>
    </section>

    <x-footer />

    @livewireScripts
</body>
</html>