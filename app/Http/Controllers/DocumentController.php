<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Document;

class DocumentController extends Controller
{
    // Menampilkan form upload dokumen siswa
    public function show($studentId)
    {
        $student = Student::findOrFail($studentId);
        $documents = $student->documents; // relasi hasMany

        return view('front.documents.show', compact('student', 'documents'));
    }

    // Menyimpan dokumen baru
    public function store(Request $request, $studentId)
    {
        $student = Student::findOrFail($studentId);

        $request->validate([
            'file' => 'required|mimes:pdf,jpg,jpeg,png|max:2048', // maksimal 2MB
            'description' => 'nullable|string',
        ]);

        // Upload file
        $filePath = $request->file('file')->store('documents', 'public');

        // Simpan di database
        Document::create([
            'student_id' => $student->id,
            'file_path' => $filePath,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Dokumen berhasil diunggah!');
    }
}
