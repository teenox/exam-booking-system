@extends('layouts.app')

@section('title', 'Edit Result')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Edit Exam Result</h1>
</div>

<div class="bg-white shadow-md rounded-lg p-6">
    <div class="mb-6 p-4 bg-gray-50 rounded">
        <h3 class="font-bold text-gray-700 mb-2">Booking Information</h3>
        <p class="text-sm text-gray-600"><strong>Candidate:</strong> {{ $result->booking->user->name }}</p>
        <p class="text-sm text-gray-600"><strong>Exam:</strong> {{ $result->booking->exam->name }}</p>
        <p class="text-sm text-gray-600"><strong>Exam Date:</strong> {{ $result->booking->exam->exam_datetime->format('d/m/Y H:i') }}</p>
        <p class="text-sm text-gray-600"><strong>Pass Score:</strong> {{ $result->booking->exam->pass_score }}/100</p>
    </div>

    <form action="{{ route('results.update', $result) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-6">
            <label for="score" class="block text-gray-700 text-sm font-bold mb-2">
                Score (out of 100) <span class="text-red-500">*</span>
            </label>
            <input type="number" name="score" id="score" value="{{ old('score', $result->score) }}" min="0" max="100" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('score') border-red-500 @enderror">
            @error('score')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
            <p class="text-gray-600 text-xs mt-1">Current result will be recalculated based on the pass score ({{ $result->booking->exam->pass_score }}/100)</p>
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Update Result
            </button>
            <a href="{{ route('results.index') }}" class="text-gray-600 hover:text-gray-900">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection