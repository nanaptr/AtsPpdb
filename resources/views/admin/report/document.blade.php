@extends('admin.layout')

@section('content')
<h2>Laporan Kelengkapan Dokumen</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Nama</th>
            <th>KK</th>
            <th>Akte</th>
            <th>Ijazah</th>
            <th>Foto</th>
            <th>Verifikasi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($documents as $doc)
            <tr>
                <td>{{ $doc->student->name }}</td>

                <td>{{ $doc->kk ? '✔' : '❌' }}</td>
                <td>{{ $doc->akte ? '✔' : '❌' }}</td>
                <td>{{ $doc->ijazah ? '✔' : '❌' }}</td>
                <td>{{ $doc->foto ? '✔' : '❌' }}</td>

                <td>
                    @if($doc->is_verified)
                        <span style="color: green;">Terverifikasi</span>
                    @else
                        <span style="color: red;">Belum</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align:center;">Belum ada data dokumen</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
