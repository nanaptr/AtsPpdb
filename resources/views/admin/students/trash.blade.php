@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Data Siswa Yang Dihapus</h2>
        <div>
            <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            @if($studentTrash->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>NISN</th>
                                <th>Email</th>
                                <th>No HP</th>
                                <th>Jenis Kelamin</th>
                                <th>Asal Sekolah</th>
                                <th>Status</th>
                                <th>Dihapus Pada</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($studentTrash as $index => $student)
                            <tr class="table-danger">
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->nisn }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->no_hp }}</td>
                                <td>{{ $student->jenis_kelamin }}</td>
                                <td>{{ $student->school_origin ?? '-' }}</td>
                                <td>
                                    @if($student->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($student->status == 'approved')
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($student->status == 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($student->status) }}</span>
                                    @endif
                                </td>
                                <td>{{ $student->deleted_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <form action="{{ route('admin.students.restore', $student->id) }}"
                                              method="POST" style="display: inline;"
                                              onsubmit="return confirm('Yakin ingin mengembalikan data siswa ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success" title="Kembalikan">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.students.forceDelete', $student->id) }}"
                                              method="POST" style="display: inline;"
                                              onsubmit="return confirm('Yakin ingin menghapus permanen data siswa ini? Tindakan ini tidak dapat dibatalkan!')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus Permanen">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-trash fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada data yang dihapus</h5>
                    <p class="text-muted">Data siswa yang dihapus akan muncul di sini</p>
                    <a href="{{ route('admin.students.index') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            @endif
        </div>
    </div>

    @if($studentTrash->count() > 0)
    <!-- Statistik Cards -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $studentTrash->count() }}</h4>
                            <p class="mb-0">Total Data Terhapus</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-trash fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
