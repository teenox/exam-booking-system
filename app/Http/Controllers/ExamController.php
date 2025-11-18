<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::latest('exam_datetime')->get();
        
        return view('exams.index', compact('exams'));
    }

    public function create()
    {
        return view('exams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'exam_datetime' => 'required|date',
            'description' => 'required',
            'pass_score' => 'required|integer|min:0|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        Exam::create($request->all());

        return redirect()->route('exams.index')
            ->with('success', 'Exam created successfully.');
    }

    public function edit(Exam $exam)
    {
        return view('exams.edit', compact('exam'));
    }

    public function update(Request $request, Exam $exam)
    {
        $request->validate([
            'name' => 'required|max:255',
            'exam_datetime' => 'required|date',
            'description' => 'required',
            'pass_score' => 'required|integer|min:0|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        $exam->update($request->all());

        return redirect()->route('exams.index')
            ->with('success', 'Exam updated successfully.');
    }
}