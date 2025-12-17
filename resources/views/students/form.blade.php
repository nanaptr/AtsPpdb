@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Formulir Pendaftaran PPDB</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label>NISN</label>
                <input type="text" name="nisn" class="form-control" required>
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
                <input type="email" name="email" class="form-control">
            </div>

            <div class="col-md-6">
                <label>No HP</label>
                <input type="number" name="no_hp" class="form-control">
            </div>
            <div class="col-6">
                <label for="document" class="form-label">Document</label>
                <input type="file" name="document" id="document"
                    class="form-control @error('document') is-invalid @enderror">
                @error('document')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>


            <div class="col-md-12">

            <div class="col-md-12 mt-3">
                <button type="submit" class="btn-primary w-100">Kirim Pendaftaran</button>
            </div>

        </div>
    </form>
</div>

{{-- <input type="hidden" name="student_id" value="{{ $student->id ?? '' }}" id="student_id">
    <div class="w-100 p-2 text-center fixed-bottom" style="background: #112646; color: white; cursor: pointer"
        onclick="createQR()">
        <i class="fa-solid fa-form"></i> Bayar Sekarang
    </div> --}}
@endsection

@push('script')
    <script>

        function createQR() {
            let data = {
            _token : "{{ csrf_token() }}",
            student_id : $('#student_id').val()
                }
                $.ajax({
                    url: "{{ route('barcode') }}",
                    type: "POST",
                    data: data,
                    success: function(response) {
                        const studentId = response.data.student_id;
                        window.location.href = `/student/${studentId}/payment`;

                    },
                    error: function(xhr) {
                        alert("Terjadi kesalahan saat mengirim data!");
                        console.log(xhr.responseText);

                    }
                });
            }
    </script>
@endpush
