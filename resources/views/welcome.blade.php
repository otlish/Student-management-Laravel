<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asian College - Student Management System</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased">

    <!-- Navigation -->
    <nav class="bg-blue-950 text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="bg-white text-red-700 p-2 rounded-full transition group-hover:bg-red-700 group-hover:text-white">
                    <i class="fas fa-graduation-cap text-xl"></i>
                </div>
                <span class="text-2xl font-bold tracking-wide">Asian College</span>
            </a>

            <!-- Socials (Desktop) -->
            <div class="hidden md:flex gap-4">
                <a href="https://www.facebook.com/achscollege" class="hover:text-red-400 transition transform hover:-translate-y-1"><i class="fab fa-facebook-f text-lg"></i></a>
                <a href="https://www.instagram.com/achscollege/" class="hover:text-red-400 transition transform hover:-translate-y-1"><i class="fab fa-instagram text-lg"></i></a>
                <a href="https://www.tiktok.com/@achscollege" class="hover:text-red-400 transition transform hover:-translate-y-1"><i class="fab fa-tiktok text-lg"></i></a>
            </div>

            <!-- Auth Buttons -->
            <div class="flex gap-4">
                <a href="{{ route('login') }}" class="flex items-center gap-2 bg-gradient-to-r from-red-700 to-red-800 hover:from-red-800 hover:to-red-900 text-white px-5 py-2 rounded-lg font-semibold transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="{{ route('register') }}" class="hidden sm:flex items-center gap-2 border-2 border-white text-white px-5 py-2 rounded-lg font-semibold transition hover:bg-transparent hover:opacity-90">
                     Sign Up
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative bg-blue-950 h-[600px] flex items-center">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0 overflow-hidden">
            <img src="{{ asset('images/tranning3.jpg') }}" alt="College Campus" class="w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-blue-950/80 bg-gradient-to-r from-blue-950/90 to-blue-900/70"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10 text-center">
            <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-6 leading-tight animate-fade-in-down">
                Empowering <span class="bg-gradient-to-r from-red-500 to-red-700 bg-clip-text text-transparent">Excellence</span> <br> in Education
            </h1>
            <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto leading-relaxed animate-fade-in-up">
                Your complete student management system for courses, exams, results, and more. Simplifying academic administration with modern tools.
            </p>
            <div class="flex justify-center gap-4 animate-fade-in-up delay-100">
                <a href="{{ route('login') }}" class="bg-gradient-to-r from-red-700 to-red-800 hover:from-red-800 hover:to-red-900 text-white px-8 py-3 rounded-xl font-bold text-lg shadow-lg transition transform hover:scale-105 border border-red-900">
                    Get Started
                </a>
                <a href="#stats" class="bg-white hover:bg-gray-100 text-blue-950 px-8 py-3 rounded-xl font-bold text-lg shadow-lg transition transform hover:scale-105">
                    Learn More
                </a>
            </div>
        </div>
    </header>

    <!-- Stats Section -->
    <section id="stats" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-white p-8 rounded-2xl shadow-xl border-t-4 border-red-600 hover:-translate-y-2 transition duration-300">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-user-graduate text-3xl text-blue-900"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-blue-900 mb-2 text-center">1,250+ Students</h3>
                    <p class="text-gray-600 text-center">Enrolled across various academic programs.</p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white p-8 rounded-2xl shadow-xl border-t-4 border-red-600 hover:-translate-y-2 transition duration-300">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-book text-3xl text-blue-900"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-blue-900 mb-2 text-center">45+ Courses</h3>
                    <p class="text-gray-600 text-center">Comprehensive curriculum for modern careers.</p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white p-8 rounded-2xl shadow-xl border-t-4 border-red-600 hover:-translate-y-2 transition duration-300">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-chart-line text-3xl text-blue-900"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-blue-900 mb-2 text-center">Real-time Results</h3>
                    <p class="text-gray-600 text-center">Instant access to grades and performance metrics.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-blue-950 inline-block border-b-4 border-red-700 pb-2">Contact Us</h2>
                <p class="mt-4 text-gray-600">Have questions? We'd love to hear from you.</p>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <form action="{{ route('contacts.store') }}" method="POST" enctype="multipart/form-data" class="bg-gray-50 p-8 rounded-2xl shadow-lg border border-gray-100">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <input type="text" name="name" placeholder="Your Name" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                    <input type="email" name="email" placeholder="Your Email" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                     <input type="text" name="phone_number" placeholder="Phone Number" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                    <select name="request" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition bg-white">
                        <option value="" disabled selected>Select Request Type</option>
                        <option value="general">General Inquiry</option>
                        <option value="admission">Admissions</option>
                        <option value="support">Technical Support</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <textarea name="message" rows="5" placeholder="Your Message" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition mb-6"></textarea>

                <div class="flex items-center justify-between">
                    <div class="relative">
                        <input type="file" name="attachement" id="attachement" class="hidden">
                        <label for="attachement" class="cursor-pointer flex items-center gap-2 text-blue-900 font-medium hover:text-blue-700 transition">
                            <i class="fas fa-paperclip"></i> Attach File
                        </label>
                    </div>
                    
                    <button type="submit" class="bg-gradient-to-r from-red-700 to-red-800 text-white px-8 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition transform hover:-translate-y-1 flex items-center gap-2">
                        <span>Send Message</span> <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-blue-950 text-white pt-20 pb-10">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <!-- Brand -->
                <div>
                     <div class="flex items-center gap-3 mb-6">
                         <div class="bg-white text-blue-900 p-2 rounded-full">
                            <i class="fas fa-graduation-cap text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold">Asian College</span>
                     </div>
                    <p class="text-gray-400 leading-relaxed">
                        Providing quality education and fostering academic excellence in the heart of Lalitpur. Join us to shape your future.
                    </p>
                </div>

                <!-- Programs -->
                <div>
                    <h4 class="text-xl font-bold mb-6 border-b-2 border-red-600 inline-block pb-2">Programs</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="{{ route('program.csit') }}" class="hover:text-red-500 transition">B.Sc. CSIT</a></li>
                        <li><a href="{{ route('program.bca') }}" class="hover:text-red-500 transition">BCA</a></li>
                        <li><a href="{{ route('program.bbm') }}" class="hover:text-red-500 transition">BBM</a></li>
                        <li><a href="{{ route('program.bbs') }}" class="hover:text-red-500 transition">BBS</a></li>
                    </ul>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-xl font-bold mb-6 border-b-2 border-red-600 inline-block pb-2">Quick Links</h4>
                     <ul class="space-y-3 text-gray-400">
                        <li><a href="{{ route('about') }}" class="hover:text-red-500 transition">About Us</a></li>
                        <li><a href="{{ route('life') }}" class="hover:text-red-500 transition">Campus Life</a></li>
                        <li><a href="{{ route('news.events') }}" class="hover:text-red-500 transition">News & Events</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-red-500 transition">Student Login</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-xl font-bold mb-6 border-b-2 border-red-600 inline-block pb-2">Get in Touch</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-center gap-3"><i class="fas fa-phone text-red-500"></i> 01-5912727</li>
                        <li class="flex items-center gap-3"><i class="fas fa-mobile-alt text-red-500"></i> +977-9765341484</li>
                        <li class="flex items-center gap-3"><i class="fas fa-envelope text-red-500"></i> info@achsnepaledu.np</li>
                        <li class="flex items-center gap-3"><i class="fas fa-map-marker-alt text-red-500"></i> Lalitpur, Nepal</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-blue-900 pt-8 text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} Asian College of Higher Studies. All Rights Reserved.
            </div>
        </div>
    </footer>

</body>
</html>