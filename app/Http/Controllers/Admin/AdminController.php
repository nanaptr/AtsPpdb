<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Pastikan middleware admin
    public function __construct()
    {
        $this->middleware(['auth','admin']);
    }

    // Dashboard
    public function dashboard()
    {
        $totalStudents = Student::count();
        return view('admin.dashboard', compact('totalStudents'));
    }

    // List Students
    public function studentsIndex()
    {
        $students = Student::all();
        return view('admin.students.index', compact('students'));
    }

    // Form Create Student
    public function studentsCreate()
    {
        return view('admin.students.create');
    }

    // Store Student
    public function studentsStore(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email',
        ]);

        Student::create($request->all());
        return redirect()->route('admin.students.index')->with('success','Student created!');
    }

    // Form Edit Student
    public function studentsEdit($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.students.edit', compact('student'));
    }

    // Update Student
    public function studentsUpdate(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,'.$student->id,
        ]);

        $student->update($request->all());
        return redirect()->route('admin.students.index')->with('success','Student updated!');
    }

    // Delete Student
    public function studentsDestroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();
        return redirect()->route('admin.students.index')->with('success','Student deleted!');
    }
    
}
