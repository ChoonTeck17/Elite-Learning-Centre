<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FAQ | Elite Learning Centre</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">

    <x-navbar/>

    <section class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-700 text-white overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_50%,rgba(255,255,255,0.1),transparent_50%)]"></div>
        <div class="relative max-w-7xl mx-auto px-6 py-32 text-center">
            <div class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-semibold mb-6">
                ❓ Got Questions?
            </div>
            <h2 class="text-5xl md:text-6xl font-extrabold mb-6 leading-tight">Frequently Asked Questions</h2>
            <p class="text-xl opacity-95 max-w-2xl mx-auto leading-relaxed">
                Find answers to common questions about our programs, enrollment, and more.
            </p>
        </div>
    </section>

    <section class="py-12 bg-white border-b sticky top-0 z-10 shadow-sm">
        <div class="max-w-5xl mx-auto px-6">
            <div class="flex flex-wrap justify-center gap-3">
                <a href="#enrollment" class="px-4 py-2 bg-indigo-100 text-indigo-700 rounded-lg text-sm font-semibold hover:bg-indigo-200 transition-colors">
                    Enrollment
                </a>
                <a href="#classes" class="px-4 py-2 bg-indigo-100 text-indigo-700 rounded-lg text-sm font-semibold hover:bg-indigo-200 transition-colors">
                    Classes
                </a>
                <a href="#fees" class="px-4 py-2 bg-indigo-100 text-indigo-700 rounded-lg text-sm font-semibold hover:bg-indigo-200 transition-colors">
                    Fees & Payment
                </a>
                <a href="#programs" class="px-4 py-2 bg-indigo-100 text-indigo-700 rounded-lg text-sm font-semibold hover:bg-indigo-200 transition-colors">
                    Programs
                </a>
                <a href="#general" class="px-4 py-2 bg-indigo-100 text-indigo-700 rounded-lg text-sm font-semibold hover:bg-indigo-200 transition-colors">
                    General
                </a>
            </div>
        </div>
    </section>

    <section class="py-24 relative">
        <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-100 rounded-full blur-3xl opacity-20"></div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-purple-100 rounded-full blur-3xl opacity-20"></div>
        
        <div class="relative max-w-4xl mx-auto px-6 space-y-16">

            <div id="enrollment">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-2xl">
                        📝
                    </div>
                    <h3 class="text-3xl font-bold">Enrollment & Registration</h3>
                </div>

                <div class="space-y-4">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">How do I enroll my child?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                You can enroll by contacting us via phone at +60 12-345 6789 or email at info@PTMD.com. We'll schedule a consultation to understand your child's needs and recommend the best program. You can also visit our center directly during business hours.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">Is there a trial class available?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                Yes! We offer a free trial class for new students. This allows your child to experience our teaching style and helps us assess their current level. Contact us to schedule your trial class today.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">What documents are required for registration?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                We require a copy of your child's birth certificate or IC, recent report card, and a completed registration form. Additional documents may be needed depending on the program.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">Can I enroll mid-term?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                Yes, we accept enrollments throughout the year. We'll provide catch-up materials and support to help your child integrate smoothly into the class.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="classes">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-2xl">
                        📚
                    </div>
                    <h3 class="text-3xl font-bold">Classes & Schedule</h3>
                </div>

                <div class="space-y-4">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">What is the class size?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                We maintain small class sizes with a maximum of 8 students per class. This ensures each student receives personalized attention and the tutor can address individual learning needs effectively.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">What are the class timings?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                Classes are held on weekdays (3pm - 9pm) and weekends (9am - 6pm). We offer flexible time slots to accommodate different schedules. Specific timings vary by program and level.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">How long is each class?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                Each class session is typically 1.5 to 2 hours long, depending on the subject and level. This duration allows for comprehensive coverage of topics with adequate practice time.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">What if my child misses a class?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                We provide class notes and materials for missed sessions. Where possible, we can arrange a brief catch-up session. However, we encourage regular attendance for best results. Please notify us in advance if your child will be absent.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="fees">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-2xl">
                        💰
                    </div>
                    <h3 class="text-3xl font-bold">Fees & Payment</h3>
                </div>

                <div class="space-y-4">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">How much are the tuition fees?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                Fees vary depending on the subject, level, and number of classes per week. Monthly fees typically range from RM250 to RM450 per subject. Please contact us for detailed pricing for specific programs.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">What payment methods do you accept?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                We accept cash, bank transfer, and online banking. Payment is due by the 5th of each month. We'll provide you with our banking details upon enrollment.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">Is there a registration fee?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                Yes, there is a one-time registration fee of RM100 which covers administrative costs and learning materials for the first month.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">Do you offer sibling discounts?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                Yes! We offer a 10% discount on the second child's tuition fees when two or more siblings are enrolled simultaneously.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="programs">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center text-2xl">
                        🎓
                    </div>
                    <h3 class="text-3xl font-bold">Programs & Curriculum</h3>
                </div>

                <div class="space-y-4">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">What subjects do you offer?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                We offer Mathematics, Additional Mathematics, Physics, Biology, Chemistry, Accounts, and English for secondary students. For primary students, we cover Mathematics, Science, English, and Bahasa Melayu.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">Do you follow the national curriculum?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                Yes, all our programs are aligned with the Malaysian national curriculum (KSSM/KSSR). We also prepare students specifically for major exams like PT3, SPM, and UPSR.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">Do you provide learning materials?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                Yes, we provide comprehensive notes, worksheets, and practice questions for all subjects. Past year exam papers are also provided for Form 3 and Form 5 students.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">Can students take multiple subjects?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                Absolutely! Many students enroll in multiple subjects. We offer package discounts for students taking 3 or more subjects.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="general">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center text-2xl">
                        ℹ️
                    </div>
                    <h3 class="text-3xl font-bold">General Questions</h3>
                </div>

                <div class="space-y-4">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">How experienced are your tutors?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                All our tutors have at least 5 years of teaching experience and are either qualified teachers or subject specialists. Many have backgrounds in education and excellent track records in improving student results.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">Do you provide progress reports?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                Yes, we provide weekly progress updates via WhatsApp and comprehensive monthly reports. We also conduct parent-teacher meetings twice a year to discuss your child's development in detail.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">Where is your center located?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                We are located in Kuala Lumpur, Malaysia. Our center is easily accessible by public transport and has ample parking for parents. Contact us for the exact address and directions.
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <button class="faq-toggle w-full px-8 py-6 text-left flex items-center justify-between hover:bg-slate-50 transition-colors">
                            <span class="font-semibold text-lg pr-8">What safety measures do you have in place?</span>
                            <span class="faq-icon text-2xl text-indigo-600 flex-shrink-0 transition-transform duration-300">+</span>
                        </button>
                        <div class="faq-content max-h-0 overflow-hidden transition-all duration-300">
                            <div class="px-8 pb-6 text-slate-600 leading-relaxed">
                                Student safety is our priority. Our center has CCTV surveillance, secure entry/exit points, and only authorized personnel are allowed on premises. We also maintain a sign-in/sign-out system for all students.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="py-20 bg-gradient-to-r from-indigo-50 to-purple-50">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm mb-6">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-sm font-semibold text-slate-700">We're here to help</span>
            </div>
            <h3 class="text-3xl md:text-4xl font-bold mb-4">Still Have Questions?</h3>
            <p class="text-slate-600 text-lg mb-8 max-w-2xl mx-auto">
                Can't find the answer you're looking for? Our team is ready to assist you.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{Route('contact')}}" class="inline-flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-4 rounded-xl font-semibold hover:shadow-xl hover:scale-105 transition-all duration-300">
                    Contact Us
                    <span>→</span>
                </a>
                <a href="tel:+60123456789" class="inline-flex items-center gap-2 bg-white border-2 border-slate-200 px-8 py-4 rounded-xl font-semibold hover:border-indigo-600 hover:text-indigo-600 transition-all duration-300">
                    <span>📱</span>
                    Call Now
                </a>
            </div>
        </div>
    </section>

    <x-footer />

    <script>
        // FAQ Accordion functionality
        document.addEventListener('DOMContentLoaded', function() {
            const faqToggles = document.querySelectorAll('.faq-toggle');
            
            faqToggles.forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const content = this.nextElementSibling;
                    const icon = this.querySelector('.faq-icon');
                    const isOpen = content.style.maxHeight && content.style.maxHeight !== '0px';
                    
                    // Close all other FAQs
                    document.querySelectorAll('.faq-content').forEach(item => {
                        item.style.maxHeight = '0px';
                    });
                    document.querySelectorAll('.faq-icon').forEach(item => {
                        item.textContent = '+';
                        item.style.transform = 'rotate(0deg)';
                    });
                    
                    // Toggle current FAQ
                    if (!isOpen) {
                        content.style.maxHeight = content.scrollHeight + 'px';
                        icon.textContent = '−';
                        icon.style.transform = 'rotate(180deg)';
                    }
                });
            });
        });
    </script>

</body>
</html>