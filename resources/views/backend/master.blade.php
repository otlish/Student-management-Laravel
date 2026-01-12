<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard - Student Management System</title>
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
    @stack('style')
</head>
<body class="bg-gray-50 text-slate-800 antialiased">

<div class="min-h-screen flex">
    
    <!-- Sidebar -->
    <aside class="w-64 bg-blue-900 text-white fixed h-full z-30 shadow-xl transition-all duration-300 ease-in-out hidden md:block">
        <!-- Logo -->
        <div class="h-16 flex items-center justify-center border-b border-blue-800">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-xl uppercase tracking-wider">
               <i class="fa-solid fa-graduation-cap text-red-500"></i> ACHS SMS
            </a>
        </div>

        <!-- Navigation -->
        <nav class="p-4 space-y-1 overflow-y-auto h-[calc(100vh-4rem)]">
            
            <p class="px-4 text-xs font-semibold text-blue-300 uppercase tracking-wider mt-4 mb-2">Main</p>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-800 hover:text-white transition {{ request()->routeIs('dashboard') ? 'bg-blue-800 text-red-400 font-medium' : 'text-blue-100' }}">
                <i class="fa-solid fa-gauge-high w-5"></i> Dashboard
            </a>

            <p class="px-4 text-xs font-semibold text-blue-300 uppercase tracking-wider mt-6 mb-2">Academic</p>
            <a href="{{ route('students.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-800 hover:text-white transition {{ request()->routeIs('students.*') ? 'bg-blue-800 text-red-400 font-medium' : 'text-blue-100' }}">
                <i class="fa-solid fa-graduation-cap w-5"></i> Students
            </a>
            <a href="{{ route('teachers.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-800 hover:text-white transition {{ request()->routeIs('teachers.*') ? 'bg-blue-800 text-red-400 font-medium' : 'text-blue-100' }}">
                <i class="fa-solid fa-chalkboard-user w-5"></i> Teachers
            </a>
            <a href="{{ route('courses.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-800 hover:text-white transition {{ request()->routeIs('courses.*') ? 'bg-blue-800 text-red-400 font-medium' : 'text-blue-100' }}">
                <i class="fa-solid fa-book w-5"></i> Courses
            </a>
            <a href="{{ route('subjects.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-800 hover:text-white transition {{ request()->routeIs('subjects.*') ? 'bg-blue-800 text-red-400 font-medium' : 'text-blue-100' }}">
                <i class="fa-solid fa-layer-group w-5"></i> Subjects
            </a>
             <a href="{{ route('enrollments.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-800 hover:text-white transition {{ request()->routeIs('enrollments.*') ? 'bg-blue-800 text-red-400 font-medium' : 'text-blue-100' }}">
                <i class="fa-solid fa-calendar-check w-5"></i> Enrollments
            </a>

            <p class="px-4 text-xs font-semibold text-blue-300 uppercase tracking-wider mt-6 mb-2">Examinations</p>
            <a href="{{ route('exams.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-800 hover:text-white transition {{ request()->routeIs('exams.*') ? 'bg-blue-800 text-red-400 font-medium' : 'text-blue-100' }}">
                <i class="fa-solid fa-file-pen w-5"></i> Exams
            </a>
            <a href="{{ route('results.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-800 hover:text-white transition {{ request()->routeIs('results.*') ? 'bg-blue-800 text-red-400 font-medium' : 'text-blue-100' }}">
                <i class="fa-solid fa-square-poll-vertical w-5"></i> Results
            </a>

            <p class="px-4 text-xs font-semibold text-blue-300 uppercase tracking-wider mt-6 mb-2">Communication</p>
             <a href="{{ route('contacts.inbox') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-800 hover:text-white transition {{ request()->routeIs('contacts.*') ? 'bg-blue-800 text-red-400 font-medium' : 'text-blue-100' }}">
                <i class="fa-solid fa-inbox w-5"></i> Inbox
            </a>

        </nav>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col md:ml-64 min-h-screen transition-all">
        
        <!-- Top Navbar -->
        <header class="bg-white shadow h-16 flex items-center justify-between px-6 sticky top-0 z-20">
            <!-- Mobile Menu Trigger (hidden by default) -->
            <button class="md:hidden text-gray-600 focus:outline-none">
                <i class="fa fa-bars text-xl"></i>
            </button>

            <!-- Search or Breadcrumb placeholders -->
            <div class="hidden md:flex items-center text-gray-500 text-sm font-medium">
                Welcome, {{ auth()->user()->name ?? 'Admin' }}
            </div>

            <!-- User Menu -->
            <div class="flex items-center gap-6">
                <a href="#" class="relative text-gray-500 hover:text-blue-900 transition">
                    <i class="fa fa-bell text-lg"></i>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] w-4 h-4 flex items-center justify-center rounded-full">3</span>
                </a>
                
                <div class="relative group">
                    <button class="flex items-center gap-2 focus:outline-none">
                        <div class="w-9 h-9 bg-blue-100 text-blue-900 rounded-full flex items-center justify-center font-bold">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </div>
                        <span class="text-sm font-medium text-gray-700 hidden sm:block">{{ auth()->user()->name ?? 'Admin' }}</span>
                        <i class="fa fa-chevron-down text-xs text-gray-400 hidden sm:block"></i>
                    </button>
                    <!-- Dropdown -->
                    <div class="absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-right z-50">
                        <div class="py-1">
                            <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-blue-900"><i class="fa fa-user mr-2 text-gray-400"></i> Profile</a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-blue-900"><i class="fa fa-cog mr-2 text-gray-400"></i> Settings</a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-medium">
                                    <i class="fa fa-sign-out-alt mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-6 overflow-y-auto">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 py-4 px-6 text-center text-sm text-gray-500">
             &copy; {{ date('Y') }} Asian College of Higher Studies. All rights reserved.
        </footer>
    </div>
</div>

</body>
</html>