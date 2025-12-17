@extends('layouts.app')

@section('content')
    <div class="container card my-5 py-4">
        <div class="card-body">
            <h5 class="text-center">Selesaikan Pembayaran</h5>
            <img src="{{ asset('storage/' . $form['Payment']['qrcode']) }}" alt=""
                class="d-block mx-auto my-4">
            <div class="w-25 d-block mx-auto mb-4">
                <table class="w-100 text-center">
                </table>
                <hr>
                @php
                    $price = $form['total_price'] + ($form['service_fee']);
                @endphp
                <div class="d-flex justify-content-end">
                    <b>Rp. {{ number_format($price, 0, ',', '.') }}</b>
                </div>
            </div>
            <form action="{{ route('payment.update', $form['id']) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-primary btn-block btn-lg">Sudah Dibayar</button>
            </form>
        </div>
    </div>
@endsection