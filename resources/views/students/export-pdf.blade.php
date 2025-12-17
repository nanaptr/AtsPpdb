<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> ppdb</title>
    <style>
        .ticket-wrapper {
            margin-left: 20%;
            width: 50%;
            margin-top: 5%;
        }
        .ticket {
            width: 100%;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="ticket-wrapper">
        @foreach ($ticket['payment'] as $form )
            <div class="ticket">
                <div style="text-align: right;">
                    <b>{{ $student['form']['name'] }}</b>
                </div>
                <hr>
                {{-- toArray --}}
                <p>Tanggal : {{ \Carbon\Carbon::parse($student['student_payment'])->format('d F, Y') }}</p>
            </div>
            <hr style="margin-bottom: 20px">
        @endforeach
    </div>
</body>
</html>