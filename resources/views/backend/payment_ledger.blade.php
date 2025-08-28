<!DOCTYPE html>
<html>

<head>
    <title>Report</title>
</head>

<body>
    @if($data->isEmpty())
    <h1 style="text-align: center;">Payment Ledger not create yeat</h1>
    @else
    <table width="100%" border="1" align="center" cellpadding="4" bordercolor="#000000" style="border-collapse:
        collapse;">
        <tr>
            <td colspan=2>
                <h1>
                    <center>{{$institute->department_name}} </center>
                </h1>
            </td>
        </tr>
        <tr>
            <td colspan=2>
                <h2>
                    <center>{{$institute->institute_name}} </center>
                </h2>
            </td>
        </tr>
        <tr>
            <td colspan=2>
                <h3>
                    <center>{{$institute->program_name}} ({{$institute->program_short_name}}) </center>
                </h3>
            </td>
        </tr>

        <tr>
            <td>Name:<b> {{$data->first()->transaction->student->user->name}} </b></td>
            <td>Roll:<b> {{$data->first()->transaction->student->st_roll}} </b></td>

        </tr>
        <tr>
            <td>Email: <b>{{$data->first()->transaction->student->user->email}} </b></td>
            <td>Mobile: <b>{{$data->first()->transaction->student->st_mobile}} </b></td>
        </tr>
        <tr>
            <td>Total Payble: <b>{{$total_payble->payble}} BDT</b></td>
            <td>Total Paid: <b>{{$total_paid->paid}} BDT</b></td>
        </tr>
        <tr>
            <td colspan=2>
                @if($total_payble->payble - $total_paid->paid == 0)
                <h2 style="color: green">
                    <center>Full Paid !</center>
                </h2>
                @else
                <h3 style="color: red">
                    <center>Total Due: {{$total_payble->payble - $total_paid->paid}} BDT</center>
                </h3>
                @endif
            </td>
        </tr>
    </table>
    <p></p>
    <br>
    <table width="100%" border="1" align="center" cellpadding="4" bordercolor="#000000" style="border-collapse:
        collapse;">
        <tr>
            <th>Sl. No.</th>
            <th>Purpose</th>
            <th>Pay Date</th>
            <th>Pay Mode</th>
            <th>Scroll</th>
            <th>Amount</th>
        </tr>
        @forelse($data as $key=>$value)
        <tr>
            <td>{{++$key}}</td>
            <td>{{$value->transaction->fee->f_title}}</td>
            <td>{{$value->pay_date}}</td>
            <td>{{$value->pay_mode}}</td>
            <td>{{$value->scroll_no}}</td>
            <td>{{$value->pay_amount}}</td>
        </tr>

        @empty
        @endforelse

    </table>

    @endif
</body>

</html>