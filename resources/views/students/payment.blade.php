@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height:80vh">
    <div class="bg-white p-4 rounded shadow text-center" style="width:360px">

        <h4>💳 Pembayaran PPDB</h4>
        <p>Atas nama <strong>{{ $student->name }}</strong></p>

        <hr>

        {{-- ================== SUDAH BAYAR ================== --}}
        @if(request()->has('done'))

            <div class="alert alert-success">
                Pembayaran sudah berhasil
            </div>

            <a href="{{ route('students.export-pdf', $student->id) }}"
               class="btn btn-outline-success w-100 mb-2">
                ⬇️ Download Bukti Pembayaran (PDF)
            </a>

            <a href="{{ route('home') }}"
               class="btn btn-primary w-100">
                ⬅️ Kembali ke Halaman Utama
            </a>

        {{-- ================== BELUM BAYAR ================== --}}
        @else

            <img src="{{ $qrUrl }}" width="220" class="mb-3">

            <p class="text-muted">Scan QR untuk melakukan pembayaran</p>

            <form method="POST" action="{{ route('students.payment.confirm', $student->id) }}">
                @csrf
                <button type="submit" class="btn btn-success w-100 mt-3">
                    Sudah Melaksanakan Pembayaran
                </button>
            </form>

        @endif

    </div>
</div>
@endsection
