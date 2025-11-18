@extends('layouts.app')

@section('title', 'Results')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Exam Results</h1>
    <a href="{{ route('results.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        Record New Result
    </a>
</div>

<div class="bg-white shadow-md rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Candidate</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Exam</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Score</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pass Score</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($results as $result)
                <tr class="{{ $result->passed ? 'bg-green-50' : 'bg-red-50' }}">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $result->booking->user->name }}</div>
                        <div class="text-sm text-gray-500">{{ $result->booking->user->email }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $result->booking->exam->name }}</div>
                        <div class="text-sm text-gray-500">{{ $result->booking->exam->exam_datetime->format('d/m/Y H:i') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-bold text-gray-900">{{ $result->score }}/100</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $result->booking->exam->pass_score }}/100</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-bold rounded-full 
                            {{ $result->passed ? 'bg-green-100 text-green-800 border-2 border-green-300' : 'bg-red-100 text-red-800 border-2 border-red-300' }}">
                            {{ $result->passed ? '✓ PASSED' : '✗ FAILED' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('results.edit', $result) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                        
                        @if(!$result->passed && $futureExams->isNotEmpty())
                            <button onclick="showRebookModal({{ $result->booking->id }}, '{{ $result->booking->user->name }}')" 
                                class="text-blue-600 hover:text-blue-900">
                                Rebook
                            </button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No results recorded yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Rebook Modal -->
<div id="rebookModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Rebook Candidate</h3>
            <p class="text-sm text-gray-500 mb-4">Select a future exam for <strong id="candidateName"></strong>:</p>
            
            <form id="rebookForm" method="POST">
                @csrf
                <select name="exam_id" required class="shadow border rounded w-full py-2 px-3 text-gray-700 mb-4">
                    <option value="">-- Select Exam --</option>
                    @foreach($futureExams as $exam)
                        <option value="{{ $exam->id }}">
                            {{ $exam->name }} - {{ $exam->exam_datetime->format('d/m/Y H:i') }}
                        </option>
                    @endforeach
                </select>
                
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeRebookModal()" 
                        class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit" 
                        class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700">
                        Rebook
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showRebookModal(bookingId, candidateName) {
    document.getElementById('candidateName').textContent = candidateName;
    document.getElementById('rebookForm').action = `/bookings/${bookingId}/rebook`;
    document.getElementById('rebookModal').classList.remove('hidden');
}

function closeRebookModal() {
    document.getElementById('rebookModal').classList.add('hidden');
}
</script>
@endsection