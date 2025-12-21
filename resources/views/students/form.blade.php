@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Formulir Pendaftaran PPDB</h2>

    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label>NISN</label>
                <input type="number" name="nisn" max="19" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="">Pilih...</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="col-md-6">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label>No HP</label>
                <input type="number" name="no_hp" max="18" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label>Dokumen</label>
                <input type="file" name="document" class="form-control">
            </div>

            <div class="col-md-6">
                <label>Asal Sekolah </label>
                <input type="text" name="asal_sekolah" class="form-control" required>
            </div>

            <div class="col-md-12 mt-3">
                <button type="submit" class="btn btn-primary w-100">
                    Kirim Pendaftaran
                </button>
            </div>

        </div>
    </form>
</div>
@endsection
