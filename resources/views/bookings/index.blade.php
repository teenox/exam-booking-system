@extends('layouts.app')

@section('title', 'Bookings')

@section('content')
<style>
    .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .btn { background: #4299e1; color: white; padding: 10px 20px; border-radius: 4px; text-decoration: none; font-weight: 600; }
    .btn:hover { background: #3182ce; }
    table { width: 100%; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    th { background: #f7fafc; padding: 12px; text-align: left; font-weight: 600; color: #4a5568; font-size: 13px; text-transform: uppercase; }
    td { padding: 12px; border-bottom: 1px solid #e2e8f0; }
    tr:last-child td { border-bottom: none; }
    .candidate-name { font-weight: 600; }
    .candidate-email { color: #718096; font-size: 14px; }
    .badge { display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 13px; font-weight: 600; }
    .badge-pass { background: #c6f6d5; color: #22543d; }
    .badge-fail { background: #fed7d7; color: #742a2a; }
</style>

<div class="header">
    <h1 style="font-size: 28px; font-weight: bold;">Bookings</h1>
    <a href="{{ route('bookings.create') }}" class="btn">Create New Booking</a>
</div>

<table>
    <thead>
        <tr>
            <th>Candidate</th>
            <th>Exam</th>
            <th>Exam Date</th>
            <th>Booked On</th>
            <th>Result</th>
        </tr>
    </thead>
    <tbody>
        @if($bookings->count() > 0)
            @foreach($bookings as $booking)
                <tr>
                    <td>
                        <div class="candidate-name">{{ $booking->user->name }}</div>
                        <div class="candidate-email">{{ $booking->user->email }}</div>
                    </td>
                    <td>{{ $booking->exam->name }}</td>
                    <td>{{ $booking->exam->exam_datetime->format('d/m/Y H:i') }}</td>
                    <td>{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($booking->result)
                            <span class="badge {{ $booking->result->passed ? 'badge-pass' : 'badge-fail' }}">
                                {{ $booking->result->score }}/100 - {{ $booking->result->passed ? 'Passed' : 'Failed' }}
                            </span>
                        @else
                            <span style="color: #a0aec0;">Not recorded yet</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="5" style="text-align: center; color: #a0aec0; padding: 30px;">
                    No bookings yet.
                </td>
            </tr>
        @endif
    </tbody>
</table>
@endsection