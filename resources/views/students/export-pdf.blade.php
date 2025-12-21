<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Pembayaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .box {
            border: 1px solid #000;
            padding: 20px;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Bukti Pembayaran PPDB</h2>

    <p><strong>Nama:</strong> {{ $student->name }}</p>
    <p><strong>NISN:</strong> {{ $student->nisn }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Tanggal:</strong> {{ $date }}</p>

    <hr>

    <p>Status Pembayaran: <strong>LUNAS</strong></p>

    <br>
    <p>Terima kasih telah melakukan pembayaran.</p>
</div>

</body>
</html>
