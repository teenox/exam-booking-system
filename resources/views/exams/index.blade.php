@extends('layouts.app')

@section('title', 'Exams')

@section('content')
<style>
    .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .btn { background: #4299e1; color: white; padding: 10px 20px; border-radius: 4px; text-decoration: none; font-weight: 600; }
    .btn:hover { background: #3182ce; }
    table { width: 100%; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    th { background: #f7fafc; padding: 12px; text-align: left; font-weight: 600; color: #4a5568; font-size: 13px; text-transform: uppercase; }
    td { padding: 12px; border-bottom: 1px solid #e2e8f0; }
    tr:last-child td { border-bottom: none; }
    .badge { display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }
    .badge-active { background: #c6f6d5; color: #22543d; }
    .badge-inactive { background: #e2e8f0; color: #4a5568; }
    .badge-yes { background: #bee3f8; color: #2c5282; }
    .badge-no { background: #fed7d7; color: #742a2a; }
</style>

<div class="header">
    <h1 style="font-size: 28px; font-weight: bold;">Exams</h1>
    <a href="{{ route('exams.create') }}" class="btn">Create New Exam</a>
</div>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Date & Time</th>
            <th>Pass Score</th>
            <th>Status</th>
            <th>Bookable</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @if($exams->count() > 0)
            @foreach($exams as $exam)
                <tr>
                    <td><strong>{{ $exam->name }}</strong></td>
                    <td>{{ $exam->exam_datetime->format('d/m/Y H:i') }}</td>
                    <td>{{ $exam->pass_score }}/100</td>
                    <td>
                        <span class="badge {{ $exam->status == 'active' ? 'badge-active' : 'badge-inactive' }}">
                            {{ ucfirst($exam->status) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $exam->isBookable() ? 'badge-yes' : 'badge-no' }}">
                            {{ $exam->isBookable() ? 'Yes' : 'No' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('exams.edit', $exam) }}" style="color: #5a67d8; font-weight: 500;">Edit</a>
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="6" style="text-align: center; color: #a0aec0; padding: 30px;">
                    No exams yet.
                </td>
            </tr>
        @endif
    </tbody>
</table>
@endsection