<!DOCTYPE html>
<html>

<head>
    <title>Payment Report</title>
</head>

<body>

    <table width="100%" align="center" cellpadding="4" bordercolor="#000000" style="border-collapse: collapse;">
        <tr>
            <td colspan=2>
                <center><b>{{$institute->department_name}} </b></center>
            </td>
        </tr>
        <tr>
            <td colspan=2>
                <center><b>{{$institute->institute_name}} </b></center>
            </td>
        </tr>
        <tr>
            <td colspan=2>
                <center><b>{{$institute->program_name}} ({{$institute->program_short_name}}) </b></center>
                </center>
            </td>
        </tr>
        <tr>
            <td colspan=2>
                <center>List of students enrolled in the Session:<b> {{$data->first()->student->semester->sem_name}}
                        {{$data->first()->student->semester->sem_year}} </b></center>
            </td>
        </tr>
        <tr>
            <td colspan=2>Total Student: <b>{{$data->count()}} </b></td>
        </tr>
    </table>
    <p></p>
    <br>
    <table width="100%" border="1" align="center" cellpadding="4" bordercolor="#000000"
        style="border-collapse: collapse;">
        <tr>
            <th>Sl. No.</th>
            <th>Student id</th>
            <th>Name</th>
            <th>Mobile</th>
            <th>Payble</th>
            <th>Paid</th>
            <th>Due</th>
        </tr>
        @forelse($data as $key=>$value)
        <tr>
            <td>{{++$key}}</td>
            <td>{{$value->student->st_roll}}</td>
            <td>{{$value->student->user->name}}</td>
            <td>{{$value->student->st_mobile}}</td>
            <td>{{$value->payble}}</td>
            <td>
                <?php 
                    $have_paid = App\Models\Payment::join('transactions', 'payments.tr_id', '=', 'transactions.id')
                                ->where('transactions.st_id',$value->st_id)
                                ->select(DB::raw("SUM(payments.pay_amount) as paid"))
                                ->first();
                    ?>
                {{$have_paid->paid}}
            </td>
            <td>
                {{$value->payble - $have_paid->paid}}
            </td>
        </tr>
        @empty
        @endforelse
    </table>
</body>

</html>