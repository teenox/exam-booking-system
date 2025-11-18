@extends('layouts.app')

@section('title', 'Record Result')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Record Exam Result</h1>
</div>

<div class="bg-white shadow-md rounded-lg p-6">
    @if($bookings->isEmpty())
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
            No bookings without results found. All candidates have had their results recorded.
        </div>
    @endif

    <form action="{{ route('results.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label for="booking_id" class="block text-gray-700 text-sm font-bold mb-2">
                Booking <span class="text-red-500">*</span>
            </label>
            <select name="booking_id" id="booking_id" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('booking_id') border-red-500 @enderror"
                onchange="updatePassScore(this)">
                <option value="">-- Select Booking --</option>
                @foreach($bookings as $booking)
                    <option value="{{ $booking->id }}" 
                        data-pass-score="{{ $booking->exam->pass_score }}"
                        {{ old('booking_id') == $booking->id ? 'selected' : '' }}>
                        {{ $booking->user->name }} - {{ $booking->exam->name }} ({{ $booking->exam->exam_datetime->format('d/m/Y') }})
                    </option>
                @endforeach
            </select>
            @error('booking_id')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="score" class="block text-gray-700 text-sm font-bold mb-2">
                Score (out of 100) <span class="text-red-500">*</span>
            </label>
            <input type="number" name="score" id="score" value="{{ old('score') }}" min="0" max="100" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('score') border-red-500 @enderror">
            @error('score')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
            <p id="passScoreInfo" class="text-gray-600 text-xs mt-1"></p>
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" {{ $bookings->isEmpty() ? 'disabled' : '' }}>
                Record Result
            </button>
            <a href="{{ route('results.index') }}" class="text-gray-600 hover:text-gray-900">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
function updatePassScore(select) {
    const selectedOption = select.options[select.selectedIndex];
    const passScore = selectedOption.getAttribute('data-pass-score');
    const infoElement = document.getElementById('passScoreInfo');
    
    if (passScore) {
        infoElement.textContent = `Pass score required: ${passScore}/100`;
    } else {
        infoElement.textContent = '';
    }
}

// Initialize on page load if there's an old value
document.addEventListener('DOMContentLoaded', function() {
    const selectElement = document.getElementById('booking_id');
    if (selectElement.value) {
        updatePassScore(selectElement);
    }
});
</script>
@endsection