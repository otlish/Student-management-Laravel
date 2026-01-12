@extends('backend.master')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-blue-900 border-l-4 border-red-500 pl-3">Results List</h2>
        <a href="{{ route('results.create') }}" class="mt-4 md:mt-0 bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-lg shadow transition flex items-center gap-2">
            <i class="fas fa-plus"></i> Add New Result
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
                    <th scope="col" class="px-6 py-4">ID</th>
                    <th scope="col" class="px-6 py-4">Student</th>
                    <th scope="col" class="px-6 py-4">Exam</th>
                    <th scope="col" class="px-6 py-4">Subject</th>
                    <th scope="col" class="px-6 py-4 text-center">Marks (Obt/Full)</th>
                    <th scope="col" class="px-6 py-4 text-center">Grade</th>
                    <th scope="col" class="px-6 py-4">Remarks</th>
                    <th scope="col" class="px-6 py-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($results as $r)
                <tr class="bg-white border-b hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium">#{{ $r->id }}</td>
                    <td class="px-6 py-4 font-semibold text-blue-900">
                        {{ $r->student->first_name ?? '' }} {{ $r->student->last_name ?? '' }}
                    </td>
                    <td class="px-6 py-4">{{ $r->exam->exam_name ?? 'N/A' }}</td>
                    <td class="px-6 py-4">{{ $r->subject->subject_name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs font-bold border border-gray-200">
                            {{ $r->obtained_marks }} / {{ $r->full_marks }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-block w-8 h-8 flex items-center justify-center rounded-full text-xs font-bold
                            {{ $r->grade == 'A+' || $r->grade == 'A' ? 'bg-green-100 text-green-700' : 
                               ($r->grade == 'F' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ $r->grade }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-500 text-sm">{{ Str::limit($r->remarks, 20) }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('results.edit', $r->id) }}" class="text-white bg-blue-600 hover:bg-blue-700 px-3 py-1.5 rounded text-xs transition" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('results.destroy', $r->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this result?');"
                                class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-white bg-red-600 hover:bg-red-700 px-3 py-1.5 rounded text-xs transition" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>

                            <a href="{{ route('results.print', $r->student_id) }}" target="_blank"
                                class="text-white bg-purple-600 hover:bg-purple-700 px-3 py-1.5 rounded text-xs transition" title="Print Marksheet">
                                <i class="fas fa-print"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500 bg-gray-50">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-clipboard-list text-gray-300 text-4xl mb-3"></i>
                            <p>No results found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection