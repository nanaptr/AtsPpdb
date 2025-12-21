<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::orderBy('created_at', 'desc')
            ->when($request->search_name, function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search_name . '%')
                      ->orWhere('nisn', 'LIKE', '%' . $request->search_name . '%');
            })
            ->get();

        return view('admin.students.index', compact('students'));
    }

    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.students.show', compact('student'));
    }
    public function approve($id)
{
    $student = Student::findOrFail($id);
    $student->status = 'approved';
    $student->save();

    return redirect()->back()->with('success', 'Siswa berhasil disetujui');
}

public function reject($id)
{
    $student = Student::findOrFail($id);
    $student->status = 'rejected';
    $student->save();

    return redirect()->back()->with('success', 'Siswa berhasil ditolak');
}


    public function create()
    {
        return view('admin.students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'nisn' => 'required|unique:students,nisn',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'email' => 'required|email|unique:students,email',
            'no_hp' => 'required',
            'school_origin' => 'required'
        ]);

        Student::create([
            'name' => $request->name,
            'nisn' => $request->nisn,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'school_origin' => $request->school_origin,
            'status' => 'pending'
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'nisn' => 'required|unique:students,nisn,' . $student->id,
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'no_hp' => 'required',
        ]);

        $student->update([
            'name' => $request->name,
            'nisn' => $request->nisn,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return back()->with('success', 'Data siswa berhasil dihapus!');
    }

    public function trash()
    {
        $studentTrash = Student::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get();

        return view('admin.students.trash', compact('studentTrash'));
    }

    public function restore($id)
    {
        $student = Student::onlyTrashed()->findOrFail($id);
        $student->restore();

        return back()->with('success', 'Data siswa berhasil dikembalikan!');
    }

    public function forceDelete($id)
    {
        $student = Student::onlyTrashed()->findOrFail($id);
        $student->forceDelete();

        return back()->with('success', 'Data siswa berhasil dihapus permanen!');
    }
}
