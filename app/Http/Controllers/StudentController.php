<?php

namespace App\Http\Controllers;

use App\Models\student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::orderBy('id', 'desc')->get();
        return view('backend.student.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'nis' => ['required', 'max:14'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $student = new Student();
        $student->name = $request->name;
        $student->nis = $request->nis;
        // $book->publisher = $request->publisher ?? 'SMK BUDI LUHUR';
        // if ($request->publisher != null) $book->publisher = $request->publisher;
        $student->save();

        return redirect()
            ->route('students.index')
            ->with('success', 'Succes add student data.');
    }

    /**
     * Display the specified resource.
     */
    public function show(student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(student $student)
    {
        return view('backend.student.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, student $student)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'nis' => ['required', 'max:14'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $student->name = $request->name;
        $student->nis = $request->nis;
        // $book->publisher = $request->publisher ?? 'SMK BUDI LUHUR';
        // if ($request->publisher != null) $author->publisher = $request->publisher;
        $student->save();

        return redirect()
            ->route('students.index')
            ->with('success', 'Succes edit admin data.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(student $student)
    {
        $student->delete();

        return back()->with('success', 'Success to delete.');
    }
}
