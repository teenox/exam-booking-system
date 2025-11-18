@extends('layouts.app')

@section('title', 'Create Bookings')

@section('content')
    <style>
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        label span { color: #e53e3e; }
        select, input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        select:focus, input:focus { outline: none; border-color: #4299e1; }
        .error { color: #e53e3e; font-size: 14px; margin-top: 5px; }
        .warning { background: #fef3c7; border: 1px solid #f59e0b; padding: 12px; border-radius: 4px; margin-bottom: 20px; }
        .btn { padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: 600; }
        .btn-primary { background: #4299e1; color: white; border: none; }
        .btn-primary:hover { background: #3182ce; }
        .btn-primary:disabled { background: #cbd5e0; cursor: not-allowed; }
        .actions { display: flex; justify-content: space-between; align-items: center; margin-top: 25px; }
    </style>

    <h1 style="margin-bottom: 25px; font-size: 28px; font-weight: bold;">Create New Booking</h1>

    <div class="form-container">
        @if($exams->isEmpty())
            <div class="warning">
                No exams available for booking right now. Exams must be active and scheduled in the future.
            </div>
        @endif

        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="user_id">
                    Candidate <span>*</span>
                </label>
                <select name="user_id" id="user_id" required>
                    <option value="">Select a candidate</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="exam_id">
                    Exam <span>*</span>
                </label>
                <select name="exam_id" id="exam_id" required>
                    <option value="">Select an exam</option>
                    @foreach($exams as $exam)
                        <option value="{{ $exam->id }}" {{ old('exam_id') == $exam->id ? 'selected' : '' }}>
                            {{ $exam->name }} - {{ $exam->exam_datetime->format('d/m/Y H:i') }}
                        </option>
                    @endforeach
                </select>
                @error('exam_id')
                    <div class="error">{{ $message }}</div>
                @enderror
                @if($exams->isNotEmpty())
                    <small style="color: #666; display: block; margin-top: 5px;">Only showing active future exams</small>
                @endif
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary" {{ $exams->isEmpty() ? 'disabled' : '' }}>
                    Create Booking
                </button>
                <a href="{{ route('bookings.index') }}" style="color: #666;">Cancel</a>
            </div>
        </form>
    </div>
@endsection