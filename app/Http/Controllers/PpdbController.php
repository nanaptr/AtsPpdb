<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PpdbController extends Controller
{
    // ==============================
    // 1. Halaman Konfirmasi Pembayaran
    // ==============================
    public function paymentPage($id)
    {
        $student = Student::with('payment')->findOrFail($id);
        return view('students.payment', compact('student'));
    }

    // ==============================
    // 2. Generate QR Code Pembayaran
    // ==============================
    public function createPayment(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
        ]);

        $code = 'PPDB-' . $request->student_id;

        $qrImage = QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->generate($code);

        $filename = $code . '.svg';
        $path = 'ppdb_qr/' . $filename;

        Storage::disk('public')->put($path, $qrImage);

        $payment = Payment::updateOrCreate(
            ['student_id' => $request->student_id],
            [
                'qrcode' => $path,
                'status' => 'waiting',
                'amount' => 50000, // Default amount
            ]
        );

        return redirect()->route('payment.show', $request->student_id)
            ->with('success', 'QR Code berhasil dibuat!');
    }

    // ==============================
    // 3. Konfirmasi Sudah Dibayar
    // ==============================
    public function paymentDone($id)
    {
        Payment::where('student_id', $id)
            ->update([
                'status' => 'paid',
                'paid_at' => now()
            ]);

        Student::where('id', $id)
            ->update(['status' => 'approved']);

        return redirect()->route('students.form')
            ->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }
}
