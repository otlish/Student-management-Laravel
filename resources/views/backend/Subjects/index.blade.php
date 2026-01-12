@extends('backend.master')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-blue-900 border-l-4 border-red-500 pl-3">Subjects List</h2>
        <a href="{{ route('subjects.create') }}" class="mt-4 md:mt-0 bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-lg shadow transition flex items-center gap-2">
            <i class="fas fa-plus"></i> Add New Subject
        </a>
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
                    <th scope="col" class="px-6 py-4">Code</th>
                    <th scope="col" class="px-6 py-4">Subject Name</th>
                    <th scope="col" class="px-6 py-4">Course</th>
                    <th scope="col" class="px-6 py-4">Credit Hours</th>
                    <th scope="col" class="px-6 py-4">Teacher</th>
                    <th scope="col" class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $s)
                <tr class="bg-white border-b hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-mono font-medium">{{ $s->subject_code }}</td>
                    <td class="px-6 py-4 font-semibold text-blue-900">{{ $s->subject_name }}</td>
                    <td class="px-6 py-4">{{ $s->course->course_name ?? 'N/A' }}</td>
                    <td class="px-6 py-4">
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                            {{ $s->credit_hours }}
                        </span>
                    </td>
                    <td class="px-6 py-4 flex items-center gap-2">
                        @if($s->teacher)
                        <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-600">
                            {{ substr($s->teacher->first_name, 0, 1) }}
                        </div>
                        <span>{{ $s->teacher->first_name }} {{ $s->teacher->last_name }}</span>
                        @else
                        <span class="text-gray-400 italic">Not Assigned</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('subjects.edit', $s->id) }}" class="text-white bg-blue-600 hover:bg-blue-700 px-3 py-1.5 rounded text-xs transition" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('subjects.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this subject?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-white bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded text-xs transition" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500 bg-gray-50">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-book text-4xl text-gray-300 mb-3"></i>
                            <p>No subjects found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection