@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h3>Upload Dokumen — {{ $student->nama }}</h3>
    <form action="{{ route('document.store', $student->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3"><label>Foto</label><input type="file" name="foto" class="form-control"></div>
        <div class="mb-3"><label>KK</label><input type="file" name="kk" class="form-control"></div>
        <div class="mb-3"><label>Ijazah/Nilai</label><input type="file" name="ijazah" class="form-control"></div>
        <button class="btn btn-success">Kirim Dokumen</button>
    </form>
</div>
@endsection
