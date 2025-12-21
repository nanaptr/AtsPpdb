@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">Detail Siswa</h2>
            </div>
            <div>
                <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <!-- Student Information Card -->
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-user"></i> Informasi Personal
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold" style="width: 35%;">NISN</td>
                                        <td>{{ $student->nisn }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Nama Lengkap</td>
                                        <td>{{ $student->name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Jenis Kelamin</td>
                                        <td>
                                            @if ($student->jenis_kelamin == 'L')
                                                <span class="badge bg-primary">Laki-laki</span>
                                            @elseif($student->jenis_kelamin == 'P')
                                                <span class="badge bg-info">Perempuan</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $student->jenis_kelamin }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Tempat Lahir</td>
                                        <td>{{ $student->tempat_lahir }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Tanggal Lahir</td>
                                        <td>{{ \Carbon\Carbon::parse($student->tanggal_lahir)->format('d F Y') }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold" style="width: 35%;">Email</td>
                                        <td><a href="mailto:{{ $student->email }}">{{ $student->email }}</a></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Nomor HP</td>
                                        <td><a href="tel:{{ $student->no_hp }}">{{ $student->no_hp }}</a></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Asal Sekolah</td>
                                        <td>{{ $student->school_origin ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Status</td>
                                        <td>
                                            @if ($student->status == 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($student->status == 'approved')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif($student->status == 'rejected')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($student->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Tanggal Daftar</td>
                                        <td>{{ $student->created_at->format('d F Y H:i') }} WIB</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                {{--
            <!-- Payment Information -->
            @if ($student->payment)
            <div class="card shadow mt-4">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-credit-card"></i> Informasi Pembayaran
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" style="width: 40%;">Status Pembayaran</td>
                                    <td>
                                        @if ($student->payment->status == 'paid')
                                            <span class="badge bg-success">Sudah Dibayar</span>
                                        @elseif($student->payment->status == 'pending')
                                            <span class="badge bg-warning">Menunggu</span>
                                        @elseif($student->payment->status == 'failed')
                                            <span class="badge bg-danger">Gagal</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($student->payment->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Jumlah</td>
                                    <td>Rp {{ number_format($student->payment->amount, 0, ',', '.') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" style="width: 40%;">Tanggal Pembayaran</td>
                                    <td>{{ $student->payment->created_at->format('d F Y H:i') }} WIB</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Metode Pembayaran</td>
                                    <td>{{ $student->payment->payment_method ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @endif --}}

                <!-- Document Information -->
                @if ($student->documents)
                    <div class="card shadow mt-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-file-alt"></i> Informasi Dokumen
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="fw-bold" style="width: 40%;">Status Dokumen</td>
                                            <td>
                                                @if ($student->documents->status == 'verified')
                                                    <span class="badge bg-success">Terverifikasi</span>
                                                @elseif($student->documents->status == 'pending')
                                                    <span class="badge bg-warning">Menunggu</span>
                                                @elseif($student->documents->status == 'rejected')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @else
                                                    <span
                                                        class="badge bg-secondary">{{ ucfirst($student->documents->status) }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="fw-bold" style="width: 40%;">Tanggal Upload</td>
                                            <td>{{ $student->documents->created_at->format('d F Y H:i') }} WIB</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Action Panel -->
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-cogs"></i> Aksi
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit Data Siswa
                            </a>

                            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                data-bs-target="#deleteModal">
                                <i class="fas fa-trash"></i> Hapus Siswa
                            </button>

                            @if ($student->status == 'pending')
                                <form action="{{ route('admin.students.approve', $student->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100 mb-2">
                                        <i class="fas fa-check"></i> Approve Siswa
                                    </button>
                                </form>

                                <form action="{{ route('admin.students.reject', $student->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger w-100">
                                        <i class="fas fa-times"></i> Tolak Siswa
                                    </button>
                                </form>
                            @elseif ($student->status == 'accepted')
                                <span class="badge bg-success">Siswa Diterima</span>
                            @elseif ($student->status == 'rejected')
                                <span class="badge bg-danger">Siswa Ditolak</span>
                            @endif
                            <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
                                <i class="fas fa-list"></i> Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Student Status Timeline -->
                <div class="card shadow mt-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-history"></i> Riwayat Status
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker bg-primary"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Pendaftaran</h6>
                                    <p class="timeline-description">{{ $student->created_at->format('d F Y H:i') }} WIB
                                    </p>
                                </div>
                            </div>
                            @if ($student->updated_at != $student->created_at)
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-warning"></div>
                                    <div class="timeline-content">
                                        <h6 class="timeline-title">Pembaruan Terakhir</h6>
                                        <p class="timeline-description">{{ $student->updated_at->format('d F Y H:i') }}
                                            WIB</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data siswa <strong>{{ $student->name }}</strong>?</p>
                    <p class="text-danger"><small>Tindakan ini tidak dapat dibatalkan dan data akan dipindahkan ke
                            trash.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 20px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-marker {
            position: absolute;
            left: -30px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid #fff;
            box-shadow: 0 0 0 2px #007bff;
        }

        .timeline-item:not(:last-child) .timeline-marker::after {
            content: '';
            position: absolute;
            left: 4px;
            top: 12px;
            width: 2px;
            height: 30px;
            background-color: #dee2e6;
        }

        .timeline-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .timeline-description {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 0;
        }
    </style>
@endsection
