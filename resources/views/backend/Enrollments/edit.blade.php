@extends('backend.master')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('enrollments.index') }}" class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow hover:bg-gray-100 transition text-blue-900">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="text-2xl font-bold text-blue-900">Edit Enrollment</h2>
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
        <form action="{{ route('enrollments.update', $enrollment->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Student -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Student <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select name="student_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition appearance-none bg-white" required>
                            <option value="">Select Student</option>
                            @foreach($students as $s)
                                <option value="{{ $s->id }}" {{ $s->id == $enrollment->student_id ? 'selected' : '' }}>
                                    {{ $s->first_name }} {{ $s->last_name }} ({{ $s->student_code }})
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-700">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Course -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Course <span class="text-red-500">*</span></label>
                     <div class="relative">
                        <select name="course_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition appearance-none bg-white" required>
                            <option value="">Select Course</option>
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}" {{ $c->id == $enrollment->course_id ? 'selected' : '' }}>
                                    {{ $c->course_name }}
                                </option>
                            @endforeach
                        </select>
                         <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-700">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Enrollment Year -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Enrollment Year <span class="text-red-500">*</span></label>
                    <input type="number" name="enrollment_year" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition" value="{{ old('enrollment_year', $enrollment->enrollment_year) }}" required>
                </div>

                <!-- Status -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Status <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition appearance-none bg-white" required>
                            <option value="Active" {{ $enrollment->status == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Completed" {{ $enrollment->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Dropped" {{ $enrollment->status == 'Dropped' ? 'selected' : '' }}>Dropped</option>
                        </select>
                         <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-700">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 border-t pt-6">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-lg shadow hover:shadow-lg transition transform hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fas fa-save"></i> Update Enrollment
                </button>
                <a href="{{ route('enrollments.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2.5 px-6 rounded-lg transition">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
