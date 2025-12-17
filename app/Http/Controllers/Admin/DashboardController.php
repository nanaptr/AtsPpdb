<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Chart Bulanan
        $months = [];
        $counts = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = Carbon::create()->month($i)->format('F');
            $counts[] = Student::whereMonth('created_at', $i)->count();
        }

        // Hitung gender
        // $male = Student::where('gender', 'Laki-laki')->count();
        // $female = Student::where('gender', 'Perempuan')->count();

        // Latest 5 students
        $students = Student::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'months',
            'counts',
            'students',
            // 'male',
            // 'female'
        ));
    }
}
