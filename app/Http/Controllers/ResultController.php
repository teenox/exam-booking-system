<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Exam;
use App\Models\Result;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index()
    {
        $results = Result::with('booking.user', 'booking.exam')->latest()->get();
        
        // Get future active exams for rebooking
        $futureExams = Exam::where('status', 'active')
                          ->where('exam_datetime', '>', now())
                          ->orderBy('exam_datetime')
                          ->get();
        
        return view('results.index', compact('results', 'futureExams'));
    }

    public function create()
    {
        // Get bookings that don't have results yet
        $bookings = Booking::doesntHave('result')
            ->with('user', 'exam')
            ->get();
        
        return view('results.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'score' => 'required|integer|min:0|max:100',
        ]);

        // Check if result already exists
        if (Result::where('booking_id', $request->booking_id)->exists()) {
            return back()->withErrors(['booking_id' => 'Result already exists for this booking.']);
        }

        Result::create($request->only('booking_id', 'score'));

        return redirect()->route('results.index')
            ->with('success', 'Result recorded successfully.');
    }

    public function edit(Result $result)
    {
        $result->load('booking.user', 'booking.exam');
        return view('results.edit', compact('result'));
    }

    public function update(Request $request, Result $result)
    {
        $request->validate([
            'score' => 'required|integer|min:0|max:100',
        ]);

        $result->update($request->only('score'));

        return redirect()->route('results.index')
            ->with('success', 'Result updated successfully.');
    }
}