<?php
namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;


class StudentPPDBController extends Controller
{
    public function create()
    {
        return view('students.form');
    }


    public function store(Request $request)
    {
        $request->validate([
            "name" => "required",
            "nisn" => "required",
            "jenis_kelamin" => "required",
            "tempat_lahir" => "required",
            "tanggal_lahir" => "required",
            "email" => "required|email|unique:students,email",
            "no_hp" => "required",
            // "school_origin" => "required",
        ]);

        // SIMPAN DATA KE TABEL STUDENTS
        $student = Student::create([
            "name" => $request->name,
            "nisn" => $request->nisn,
            "jenis_kelamin" => $request->jenis_kelamin,
            "tempat_lahir" => $request->tempat_lahir,
            "tanggal_lahir" => $request->tanggal_lahir,
            "email" => $request->email,
            "no_hp" => $request->no_hp,
            // "school_origin" => $request->school_origin,
            // "status" => "pending",
        ]);


        // setelah berhasil → redirect ke pembayaran
        //return redirect()->route('success', 'Pendaftaran berhasil! Silakan lanjut ke pembayaran.');
        return redirect()
    ->route('students.payment.create', $student->id)
    ->with('success', 'Pendaftaran berhasil, silakan lanjut ke pembayaran');
    }
    public function up()
{
    Schema::create('contacts', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email');
        $table->text('message');
        $table->timestamps();
    });
}

}