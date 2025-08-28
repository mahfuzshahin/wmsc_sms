<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Payment Report </title>
</head>

<body>
    <div class="container mt-5">
        <h2 style="text-align: center;">Payment Report: {{date('d F Y', strtotime($start))}} to
            {{date('d F Y', strtotime($end))}} ({{$report_head}})</h2>
        <table border="1" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left;">
                    <th>SL</th>
                    <th>Payment Date</th>
                    <th>Roll</th>
                    <th>Student Name</th>
                    <th>Mobile</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @php
                $totalAmount = 0;
                @endphp
                @foreach($payments as $payment)
                @php
                $totalAmount += $payment->total_amount;
                @endphp
                <tr>
                    {{$payment->pay_date ??''}}
                    <td>{{$loop->iteration}}</td>
                    <td>{{date('d F Y', strtotime($payment->pay_date))}}</td>
                    <td>{{$payment->student->st_roll ?? ''}}</td>
                    <td>{{$payment->student->user->name ?? ''}}</td>
                    <td>{{$payment->student->st_mobile ?? ''}}</td>
                    <td style="text-align: right;">{{ number_format($payment->total_amount, 2) }}</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="5" style="text-align: right;"><strong>Total (in BDT):</strong></td>
                    <td style="text-align: right;"><strong>{{ number_format($totalAmount, 2) }}</strong></td>
                </tr>
                @if(count($payments) == 0)
                <tr style="text-align: center;">
                    <td colspan="6" class="text-center">No data found</td> <!-- If no data found -->
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</body>

</html>