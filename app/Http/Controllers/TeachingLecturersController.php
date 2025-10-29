<?php

namespace App\Http\Controllers;

use App\Models\teaching_lecturers;
use App\Models\University;
use App\Http\Requests\StoreTeachingLecturerRequest;
use App\Http\Requests\UpdateTeachingLecturerRequest;
use App\Models\lecturers;

class TeachingLecturersController extends Controller
{
    public function index()
    {
        $teachings = teaching_lecturers::with(['lecturer', 'class'])->get();
        return view('teaching_lecturers.index', compact('teachings'));
    }

    public function create()
    {
        $lecturers = lecturers::all();
        $classes = Classes::all();
        return view('teaching_lecturers.form', compact('lecturers', 'classes'));
    }

    public function store(StoreTeachingLecturerRequest $request)
    {
        teaching_lecturers::create($request->validated());

        return redirect()->route('teaching_lecturers.index')
            ->with('success', 'Teaching Lecturer created successfully!');
    }

    public function show(teaching_lecturers $teaching_lecturer)
    {
        return view('teaching_lecturers.show', compact('teaching_lecturer'));
    }

    public function edit(teaching_lecturers $teaching_lecturer)
    {
        $lecturers = lecturers::all();
        $classes = Classes::all();
        return view('teaching_lecturers.form', compact('teaching_lecturer', 'lecturers', 'classes'));
    }

    public function update(UpdateTeachingLecturerRequest $request, teaching_lecturers $teaching_lecturer)
    {
        $teaching_lecturer->update($request->validated());

        return redirect()->route('teaching_lecturers.index')
            ->with('success', 'Teaching Lecturer updated successfully!');
    }

    public function destroy(teaching_lecturers $teaching_lecturer)
    {
        $teaching_lecturer->delete();

        return redirect()->route('teaching_lecturers.index')
            ->with('success', 'Teaching Lecturer deleted successfully!');
    }
}
