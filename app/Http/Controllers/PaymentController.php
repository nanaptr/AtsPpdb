<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function create(Student $student)
    {
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=PPDB-' . $student->id;

        return view('students.payment', compact('student', 'qrUrl'));
    }

    public function confirm(Student $student)
    {
        return redirect()->route(
            'students.payment.create',
            ['student' => $student->id, 'done' => 1]
        );
}
public function downloadPdf(Student $student)
{
    $pdf = Pdf::loadView('students.export-pdf', [
        'student' => $student,
        'date' => now()->format('d-m-Y')
    ]);

    return $pdf->download('bukti-pembayaran-'.$student->id.'.pdf');
}
    }

