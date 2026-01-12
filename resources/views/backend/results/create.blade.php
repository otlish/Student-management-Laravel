@extends('backend.master')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('results.index') }}" class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow hover:bg-gray-100 transition text-blue-900">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="text-2xl font-bold text-blue-900">Add New Result</h2>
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
        <form action="{{ route('results.store') }}" method="POST" id="resultForm">
            @csrf

            <h3 class="text-lg font-semibold text-gray-700 mb-4 border-b pb-2">Result Details</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Student -->
                <div class="md:col-span-2">
                    <label class="block mb-2 text-sm font-bold text-gray-700">Student <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select name="student_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition appearance-none bg-white" required>
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->first_name }} {{ $student->last_name }} ({{ $student->student_id }})</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-700">
                             <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Exam -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Exam <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select name="exam_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition appearance-none bg-white" required>
                            <option value="">Select Exam</option>
                            @foreach($exams as $exam)
                            <option value="{{ $exam->id }}">{{ $exam->exam_name }}</option>
                            @endforeach
                        </select>
                         <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-700">
                             <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Subject -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Subject <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select name="subject_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition appearance-none bg-white" required>
                            <option value="">Select Subject</option>
                            @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}">{{ $subject->subject_name }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-700">
                             <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Semester -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Semester <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select name="semester" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition appearance-none bg-white" required>
                            <option value="">Select Semester</option>
                            @for($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                         <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-700">
                             <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <!-- Full Marks -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Full Marks <span class="text-red-500">*</span></label>
                    <input type="number" name="full_marks" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition" value="100" required>
                </div>

                <!-- Pass Marks -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Pass Marks <span class="text-red-500">*</span></label>
                    <input type="number" name="pass_marks" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition" value="40" required>
                </div>

                <!-- Obtained Marks -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Obtained Marks <span class="text-red-500">*</span></label>
                    <input type="number" name="obtained_marks" class="w-full px-4 py-2 border border-blue-500 bg-blue-50 rounded-lg focus:ring-2 focus:ring-blue-200 outline-none transition font-bold text-blue-900" required>
                </div>

                <!-- Grade -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Grade <span class="text-red-500">*</span></label>
                    <input type="text" name="grade" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition" placeholder="e.g. A+" required>
                </div>

                <!-- Remarks -->
                <div class="md:col-span-2">
                    <label class="block mb-2 text-sm font-bold text-gray-700">Remarks <span class="text-red-500">*</span></label>
                    <input type="text" name="remarks" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition" placeholder="e.g. Excellent / Good / Needs Improvement" required>
                </div>

            </div>

            <div class="flex items-center gap-4 border-t pt-6">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-lg shadow hover:shadow-lg transition transform hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fas fa-save"></i> Save Result
                </button>
                <a href="{{ route('results.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2.5 px-6 rounded-lg transition">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>
@endsection

