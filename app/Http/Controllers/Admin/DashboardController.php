<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
{
    // TOTAL
    $totalStudents = Student::count();

    // GENDER
    $male = Student::where('jenis_kelamin', 'Laki-laki')->count();
    $female = Student::where('jenis_kelamin', 'Perempuan')->count();

    // DATA TERBARU (TABLE)
    $students = Student::latest()->take(5)->get();

    // CHART BULANAN
    $months = [
        'Jan','Feb','Mar','Apr','Mei','Jun',
        'Jul','Agu','Sep','Okt','Nov','Des'
    ];

    $monthly = Student::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('month')
        ->pluck('total', 'month')
        ->toArray();

    $counts = [];
    for ($i = 1; $i <= 12; $i++) {
        $counts[] = $monthly[$i] ?? 0;
    }

    return view('admin.dashboard', compact(
        'totalStudents',
        'male',
        'female',
        'students',
        'months',
        'counts'
    ));
}
}