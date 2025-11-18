@extends('layouts.app')

@section('title', 'Edit Exam')

@section('content')
<style>
    .form-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .field { margin-bottom: 20px; }
    label { display: block; margin-bottom: 6px; font-weight: 600; }
    label .required { color: #e53e3e; }
    input, textarea, select { 
        width: 100%; 
        padding: 10px; 
        border: 1px solid #ddd; 
        border-radius: 4px; 
    }
    input:focus, textarea:focus, select:focus { 
        outline: none; 
        border-color: #4299e1; 
    }
    .error { color: #e53e3e; font-size: 14px; margin-top: 4px; }
    .actions { display: flex; justify-content: space-between; margin-top: 25px; }
    .btn { padding: 10px 24px; border-radius: 4px; font-weight: 600; cursor: pointer; }
    .btn-primary { background: #4299e1; color: white; border: none; }
    .btn-primary:hover { background: #3182ce; }
</style>

<h1 style="margin-bottom: 25px; font-size: 28px; font-weight: bold;">Edit Exam</h1>

<div class="form-box">
    <form action="{{ route('exams.update', $exam) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="field">
            <label for="name">
                Exam Name <span class="required">*</span>
            </label>
            <input type="text" name="name" id="name" value="{{ old('name', $exam->name) }}" required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="exam_datetime">
                Date & Time <span class="required">*</span>
            </label>
            <input type="datetime-local" name="exam_datetime" id="exam_datetime" 
                value="{{ old('exam_datetime', $exam->exam_datetime->format('Y-m-d\TH:i')) }}" required>
            @error('exam_datetime')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="description">
                Description <span class="required">*</span>
            </label>
            <textarea name="description" id="description" rows="4" required>{{ old('description', $exam->description) }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="pass_score">
                Pass Score (out of 100) <span class="required">*</span>
            </label>
            <input type="number" name="pass_score" id="pass_score" 
                value="{{ old('pass_score', $exam->pass_score) }}" min="0" max="100" required>
            @error('pass_score')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="status">
                Status <span class="required">*</span>
            </label>
            <select name="status" id="status" required>
                <option value="active" {{ old('status', $exam->status) == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $exam->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Update Exam</button>
            <a href="{{ route('exams.index') }}" style="color: #666;">Cancel</a>
        </div>
    </form>
</div>
@endsection