@extends('backend.master')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-blue-900 border-l-4 border-red-500 pl-3">Exams List</h2>
        @role(['admin', 'teacher'])
        <a href="{{ route('exams.create') }}" class="mt-4 md:mt-0 bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-lg shadow transition flex items-center gap-2">
            <i class="fas fa-plus"></i> Add New Exam
        </a>
        @endrole
    </div>

    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
        <p class="font-bold">Success</p>
        <p>{{ session('success') }}</p>
    </div>
    @endif

    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="w-full text-sm text-left text-gray-700">
            <thead class="text-xs text-white uppercase bg-blue-900">
                <tr>
                    <th scope="col" class="px-6 py-4">ID</th>
                    <th scope="col" class="px-6 py-4">Exam Name</th>
                    <th scope="col" class="px-6 py-4">Course</th>
                    <th scope="col" class="px-6 py-4">Year</th>
                    <th scope="col" class="px-6 py-4">Term</th>
                    <th scope="col" class="px-6 py-4">Start Date</th>
                    <th scope="col" class="px-6 py-4">End Date</th>
                    <th scope="col" class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($exams as $exam)
                <tr class="bg-white border-b hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium">#{{ $exam->id }}</td>
                    <td class="px-6 py-4 text-gray-800 font-bold">{{ $exam->exam_name }}</td>
                    <td class="px-6 py-4 text-gray-600">
                        <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded text-xs font-semibold">
                            {{ $exam->course->course_name ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $exam->exam_year }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $exam->exam_term }}</td>
                    <td class="px-6 py-4 text-gray-600 flex items-center gap-2">
                         <i class="far fa-calendar-alt text-gray-400"></i> {{ $exam->start_date }}
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                         <i class="far fa-calendar-check text-gray-400"></i> {{ $exam->end_date }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @role(['admin', 'teacher'])
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('exams.edit', $exam->id) }}" class="text-white bg-blue-600 hover:bg-blue-700 px-3 py-1.5 rounded text-xs transition" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('exams.destroy', $exam->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this exam?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-white bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded text-xs transition" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                        @else
                        <span class="text-gray-400 text-xs italic">Read Only</span>
                        @endrole
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500 bg-gray-50">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-clipboard-list text-gray-300 text-4xl mb-3"></i>
                            <p>No exams found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection