@extends('backend.master')

@section('content')
<div class="space-y-8">
    
    <!-- Welcome Section Removed -->


    <!-- Quick Actions -->
    <div>
        <h2 class="text-xl font-bold text-blue-900 mb-4 border-l-4 border-red-600 pl-3">Quick Actions</h2>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('students.create') }}" class="flex items-center gap-3 bg-red-700 hover:bg-red-800 text-white px-6 py-4 rounded-xl shadow-md transition transform hover:-translate-y-1">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div>
                    <span class="block font-bold">Add New Student</span>
                    <span class="text-xs text-red-100">Register admission</span>
                </div>
            </a>

            <a href="{{ route('teachers.create') }}" class="flex items-center gap-3 bg-white hover:bg-gray-50 text-blue-900 border border-gray-200 px-6 py-4 rounded-xl shadow-sm transition transform hover:-translate-y-1">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div>
                    <span class="block font-bold">Add Teacher</span>
                    <span class="text-xs text-gray-500">New faculty member</span>
                </div>
            </a>

            <a href="{{ route('courses.create') }}" class="flex items-center gap-3 bg-white hover:bg-gray-50 text-blue-900 border border-gray-200 px-6 py-4 rounded-xl shadow-sm transition transform hover:-translate-y-1">
                <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-book"></i>
                </div>
                <div>
                    <span class="block font-bold">Add Course</span>
                    <span class="text-xs text-gray-500">New academic program</span>
                </div>
            </a>
            
             <a href="{{ route('subjects.create') }}" class="flex items-center gap-3 bg-white hover:bg-gray-50 text-blue-900 border border-gray-200 px-6 py-4 rounded-xl shadow-sm transition transform hover:-translate-y-1">
                <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-book-open"></i>
                </div>
                <div>
                    <span class="block font-bold">Add Subject</span>
                    <span class="text-xs text-gray-500">Assign to course</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="pt-10">
        <h2 class="text-xl font-bold text-blue-900 mb-4 mt-4 border-l-4 border-red-600 pl-3">Overview</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Students Card -->
            <div class="bg-white rounded-xl shadow-md p-6 border-b-4 border-blue-600 hover:shadow-lg transition">
                <div class="flex justify-between items-center mb-4">
                    <div class="bg-blue-50 text-blue-600 p-3 rounded-lg">
                        <i class="fas fa-user-graduate text-xl"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $students_count ?? 0 }}</h3>
                <p class="text-gray-500 text-sm font-medium">Total Students</p>
            </div>

            <!-- Teachers Card -->
            <div class="bg-white rounded-xl shadow-md p-6 border-b-4 border-red-600 hover:shadow-lg transition">
                <div class="flex justify-between items-center mb-4">
                    <div class="bg-red-50 text-red-600 p-3 rounded-lg">
                        <i class="fas fa-chalkboard-teacher text-xl"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $teachers_count ?? 0 }}</h3>
                <p class="text-gray-500 text-sm font-medium">Total Teachers</p>
            </div>

            <!-- Courses Card -->
            <div class="bg-white rounded-xl shadow-md p-6 border-b-4 border-green-500 hover:shadow-lg transition">
                <div class="flex justify-between items-center mb-4">
                    <div class="bg-green-50 text-green-600 p-3 rounded-lg">
                         <i class="fas fa-layer-group text-xl"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $courses_count ?? 0 }}</h3>
                <p class="text-gray-500 text-sm font-medium">Active Courses</p>
            </div>

            <!-- Subjects Card -->
            <div class="bg-white rounded-xl shadow-md p-6 border-b-4 border-purple-500 hover:shadow-lg transition">
                <div class="flex justify-between items-center mb-4">
                    <div class="bg-purple-50 text-purple-600 p-3 rounded-lg">
                        <i class="fas fa-book-open text-xl"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-800 mb-1">{{ $subjects_count ?? 0 }}</h3>
                <p class="text-gray-500 text-sm font-medium">Total Subjects</p>
            </div>
        </div>
    </div>
</div>
@endsection

