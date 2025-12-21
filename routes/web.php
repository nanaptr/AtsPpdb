<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\StudentPPDBController;
use App\Http\Controllers\ContactController;


// Home
Route::get('/', function () {
    return view('home');
})->name('home');

Route::post('/contact/send', [ContactController::class, 'store'])->name('contact.send');

// FORM PENDAFTARAN
Route::get('/pendaftaran', [StudentPPDBController::class, 'create'])->name('students.form');
Route::post('/pendaftaran', [StudentPPDBController::class, 'store'])->name('students.store');
//contact
Route::post('/contact/send', [ContactController::class, 'store'])
    ->name('contact.send');
// PAYMENT
Route::get('/students/{student}/payment', [PaymentController::class, 'create'])
    ->name('students.payment.create');

Route::post('/students/{student}/payment/confirm', [PaymentController::class, 'confirm'])
    ->name('students.payment.confirm');
    Route::get('/students/{student}/payment/pdf', [PaymentController::class, 'downloadPdf'])
    ->name('students.export-pdf');

// DOKUMEN (PUBLIC FRONT)
Route::get('/dokumen/{student}', [DocumentController::class, 'show'])->name('document.show');
Route::post('/dokumen/{student}', [DocumentController::class, 'store'])->name('document.store');
Route::get('/reports/documents', [DocumentController::class, 'report'])->name('reports.documents');

// SUKSES
Route::get('/pendaftaran/sukses', function(){
    return view('ppdb.success');
})->name('ppdb.success');

// Login Register
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginAuth'])->name('login.post');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerPost'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ADMIN ROUTES
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Students CRUD
    Route::get('/students/trash', [AdminStudentController::class, 'trash'])->name('students.trash');

    // Route::resource('students', AdminStudentController::class);
    Route::resource('students', AdminStudentController::class);
    Route::post('/students/{id}/approve', [AdminStudentController::class, 'approve'])
    ->name('students.approve');
    Route::post('/students/{id}/reject', [AdminStudentController::class, 'reject'])
    ->name('students.reject');

   // Route::get('/students/{student}', [AdminStudentController::class, 'show']) ->name('admin.students.show');
    //Route::resource('students', AdminStudentController::class) ->except(['show']);

    // DataTables
    Route::get('/students/datatables', [AdminStudentController::class, 'datatables'])->name('students.datatables');

    // Trash
    Route::patch('/students/restore/{id}', [AdminStudentController::class, 'restore'])->name('students.restore');
    Route::delete('/students/{id}/force-delete', [AdminStudentController::class, 'forceDelete'])->name('students.forceDelete');
});
