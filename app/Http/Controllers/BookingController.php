<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Exam;
use App\Models\User;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('user', 'exam', 'result')->latest()->get();
        
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $users = User::all();
        // Only get exams that are active and haven't happened yet
        $exams = Exam::where('status', 'active')
                     ->where('exam_datetime', '>', now())
                     ->orderBy('exam_datetime')
                     ->get();
        
        return view('bookings.create', compact('users', 'exams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'exam_id' => 'required|exists:exams,id',
        ]);

        $exam = Exam::find($request->exam_id);
        
        // Check if this exam can be booked
        if ($exam->status !== 'active' || $exam->exam_datetime <= now()) {
            return back()->withErrors(['exam_id' => 'This exam is no longer available for booking.']);
        }

        // Check if already booked
        $exists = Booking::where('user_id', $request->user_id)
                        ->where('exam_id', $request->exam_id)
                        ->exists();

        if ($exists) {
            return back()->withErrors(['exam_id' => 'This candidate is already booked for this exam.']);
        }

        Booking::create($request->only('user_id', 'exam_id'));

        return redirect()->route('bookings.index')
            ->with('success', 'Booking created successfully.');
    }

    public function rebook(Request $request, Booking $booking)
    {
        // Make sure they actually failed
        if (!$booking->result || $booking->result->passed) {
            return back()->withErrors(['error' => 'Only failed candidates can be rebooked.']);
        }

        $request->validate([
            'exam_id' => 'required|exists:exams,id',
        ]);

        $exam = Exam::find($request->exam_id);
        
        if ($exam->status !== 'active' || $exam->exam_datetime <= now()) {
            return back()->withErrors(['exam_id' => 'This exam is not available.']);
        }

        // Don't allow duplicate bookings
        $exists = Booking::where('user_id', $booking->user_id)
                        ->where('exam_id', $request->exam_id)
                        ->exists();

        if ($exists) {
            return back()->withErrors(['exam_id' => 'Already booked for this exam.']);
        }

        Booking::create([
            'user_id' => $booking->user_id,
            'exam_id' => $request->exam_id,
        ]);

        return redirect()->route('results.index')
            ->with('success', 'Candidate has been rebooked.');
    }
}