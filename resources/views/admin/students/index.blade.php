@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h3 class="fw-bold mb-0">📋 Daftar Siswa PPDB</h3>

        <div>
            <a href="{{ route('admin.students.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah Siswa
            </a>
            <a href="{{ route('admin.students.trash') }}" class="btn btn-warning btn-sm ms-1">
                <i class="fas fa-trash me-1"></i> Data Sampah
            </a>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- SEARCH --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET">
                <div class="row g-2">
                    <div class="col-md-10">
                        <input type="text"
                               name="search_name"
                               value="{{ request('search_name') }}"
                               class="form-control"
                               placeholder="🔍 Cari nama siswa...">
                    </div>
                    <div class="col-md-2 d-grid">
                        <button class="btn btn-primary">
                            Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle table-bordered">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama</th>
                            <th>NISN</th>
                            <th>Status</th>
                            <th width="25%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $index => $student)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $student->name }}</td>
                            <td>{{ $student->nisn }}</td>

                            {{-- STATUS --}}
                            <td class="text-center">
                                @if($student->status == 'pending')
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i> Pending
                                    </span>
                                @elseif($student->status == 'approved')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i> Disetujui
                                    </span>
                                @elseif($student->status == 'rejected')
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times me-1"></i> Ditolak
                                    </span>
                                @else
                                    <span class="badge bg-secondary">-</span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="text-center">

                                {{-- DETAIL (SELALU ADA) --}}
                                <a href="{{ route('admin.students.show', $student->id) }}"
                                   class="btn btn-info btn-sm text-white">
                                    <i class="fas fa-eye"></i>
                                </a>

                                {{-- EDIT (HANYA SAAT PENDING) --}}
                                @if($student->status == 'pending')
                                    <a href="{{ route('admin.students.edit', $student->id) }}"
                                       class="btn btn-warning btn-sm text-white">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif

                                {{-- HAPUS --}}
                                <form action="{{ route('admin.students.destroy', $student->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus data ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-folder-open fa-2x mb-2"></i>
                                <br> Belum ada data siswa
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row mt-4 g-3">
        @php
            $cards = [
                ['title'=>'Total Siswa','count'=>$students->count(),'color'=>'primary','icon'=>'users'],
                ['title'=>'Pending','count'=>$students->where('status','pending')->count(),'color'=>'warning','icon'=>'clock'],
                ['title'=>'Disetujui','count'=>$students->where('status','approved')->count(),'color'=>'success','icon'=>'check'],
                ['title'=>'Ditolak','count'=>$students->where('status','rejected')->count(),'color'=>'danger','icon'=>'times'],
            ];
        @endphp

        @foreach($cards as $card)
        <div class="col-md-3">
            <div class="card bg-{{ $card['color'] }} text-white shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-bold">{{ $card['count'] }}</h3>
                        <p class="mb-0">{{ $card['title'] }}</p>
                    </div>
                    <i class="fas fa-{{ $card['icon'] }} fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
