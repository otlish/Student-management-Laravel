@extends('backend.master')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('teachers.index') }}" class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow hover:bg-gray-100 transition text-blue-900">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="text-2xl font-bold text-blue-900">Edit Teacher</h2>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-bold text-red-800">There were errors with your submission</h3>
                    <ul class="mt-2 list-disc list-inside text-sm text-red-700 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-md p-8 border-t-4 border-red-600">
        <form action="{{ route('teachers.update', $teacher->id) }}" method="POST">
            @csrf
            @method('PUT')

            <h3 class="text-lg font-semibold text-gray-700 mb-4 border-b pb-2">Personal Information</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Code -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Teacher Code <span class="text-red-500">*</span></label>
                    <input type="text" name="teacher_code" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition" value="{{ old('teacher_code', $teacher->teacher_code) }}" required>
                </div>

                <!-- First Name -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">First Name <span class="text-red-500">*</span></label>
                    <input type="text" name="first_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition" value="{{ old('first_name', $teacher->first_name) }}" required>
                </div>

                <!-- Last Name -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Last Name <span class="text-red-500">*</span></label>
                    <input type="text" name="last_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition" value="{{ old('last_name', $teacher->last_name) }}" required>
                </div>
            </div>

            <h3 class="text-lg font-semibold text-gray-700 mb-4 border-b pb-2 pt-2">Professional Details</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Qualification -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Qualification <span class="text-red-500">*</span></label>
                    <input type="text" name="qualification" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition" value="{{ old('qualification', $teacher->qualification) }}" required>
                </div>

                 <!-- Email -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition" value="{{ old('email', $teacher->email) }}" required>
                </div>

                <!-- Phone -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Phone Number <span class="text-red-500">*</span></label>
                    <input type="text" name="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition" value="{{ old('phone', $teacher->phone) }}" required>
                </div>

                 <div class="md:col-span-2">
                    <label class="block mb-2 text-sm font-bold text-gray-700">Address <span class="text-red-500">*</span></label>
                    <textarea name="address" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition" required>{{ old('address', $teacher->address) }}</textarea>
                </div>
            </div>

            <div class="flex items-center gap-4 border-t pt-6">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-lg shadow hover:shadow-lg transition transform hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fas fa-save"></i> Update Teacher
                </button>
                <a href="{{ route('teachers.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2.5 px-6 rounded-lg transition">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
