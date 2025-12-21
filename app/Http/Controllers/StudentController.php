

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Yajra\DataTables\Facades\DataTables;

class StudentController extends Controller
{


    public function index()
    {
        $students = Student::orderBy('created_at', 'desc')->get(); // ambil semua data
        return view('admin.students.index', compact('students'));
    }

    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.students.show', compact('student'));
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
            // 'school_origin' => $request->school_origin,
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
            'nisn' => 'required|unique:students,nisn,'.$student->id,
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'email' => 'required|email|unique:students,email,'.$student->id,
            'no_hp' => 'required',
            // 'school_origin' => 'required'
        ]);

        $student->update([
            'name' => $request->name,
            'nisn' => $request->nisn,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            // 'school_origin' => $request->school_origin,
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
        $studentTrash = Student::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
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

    public function payment($id)
    {
        $student = Student::findOrFail($id);

        // contoh QR (sesuaikan punyamu)
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=PAYMENT-'.$student->id;

        return view('students.payment', compact('student', 'qrUrl'));
    }

        public function confirmPayment($id)
{
    return redirect()
        ->route('students.payment', $id)
        ->with('success', 'Pembayaran berhasil dikonfirmasi');
}
    }
