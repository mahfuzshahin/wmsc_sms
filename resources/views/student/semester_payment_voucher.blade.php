<!DOCTYPE html>
<html>

<head>
    <style>
    .container {
        width: 100%;
    }

    .column {
        float: left;
        width: 30.00%;
        margin: 10px;
        font-size: 12px;
    }

    .vertical {
        border-left: 3px dotted black;
        height: 600px;
        position: absolute;
        left: 32%;
    }

    .vertical2 {
        border-left: 3px dotted black;
        height: 600px;
        position: absolute;
        left: 64%;
    }

    .clear {
        clear: both;
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="column">
            <div>
                <div class="col-sm-9">
                    <p style="text-align: center"><b>Jahangirnagar University</b></p>
                    <p style="text-align: center"><b>{{$institute->program_short_name}} Program</b></p>
                    <p style="text-align: center">
                        Agrani Bank Limited, Jahangirnagar University Branch <br />
                        Account Name: Weekend Program Department of Chemistry<br />
                        <b>Online Account Number: 0200015847985</b>
                    </p>
                </div>
                <table style="width: 100%; text-align: left; border: none">
                    <tbody>
                        <tr>
                            <td colspan="2">Student Name: <b>{{$student->user->name}}</b></td>
                        </tr>
                        <tr>
                            <td>Student ID: <b>{{$student->st_roll}}</b></td>
                            <td><b>Date:</b>
                                <span style="color: #6c757d;">
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">d</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">d</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">m</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">m</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">y</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">y</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">y</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">y</span>
                                </span>

                            </td>
                        </tr>
                        <tr>
                            <td>Batch: <b>{{$student->semester->batch}}</b></td>
                            <td>Mobile: <b>{{$student->st_mobile}}</b></td>
                        </tr>
                        <tr>
                            <td>Semester</td>
                            <td><b>{{$transactions->first()->semester->sem_name}},
                                    {{$transactions->first()->semester->sem_year}}</b></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div>
                <div class="col-sm-12">
                    <table style="border: 1px solid black;border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="border: 1px solid black;border-collapse: collapse;"><b>Purpose</b>
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;"><b>Taka</b>
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;"><b>Ps</b>
                                </td>
                            </tr>
                            @foreach($transactions as $value)
                            <tr>
                                <td style="border: 1px solid black;border-collapse: collapse;">
                                    {{$value->tr_description}}
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;">{{$value->tr_payble}}
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;">00
                                </td>
                            </tr>
                            @endforeach

                            <tr>
                                <td style="border: 1px solid black;border-collapse: collapse;">
                                    <b>Total Payable Amount</b>
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;">
                                    <b>{{$semester_pay->payble}}</b>
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;"><b>00</b>
                                </td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid black;">Total Payable Amount in words:</td>
                                <td colspan="2" style="border: 1px solid black;border-collapse: collapse;">
                                    <b>{{$amountInWords}} Taka Only</b>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <p></p>
            <p></p>
            <p></p>
            <p></p>
            <div>
                <hr />
                <table width="100%">
                    <tbody>
                        <tr>
                            <td><b>Student</b>
                            </td>
                            <td><b>Cashier</b>
                            </td>
                            <td><b>Officer</b>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <p></p>
                <p style="text-align: center;"><b>Student Copy</b></p>
            </div>
        </div>

        <div class="vertical"></div>
        <div class="column">
            <div>
                <div class="col-sm-9">
                    <p style="text-align: center"><b>Jahangirnagar University</b></p>
                    <p style="text-align: center"><b>{{$institute->program_short_name}} Program</b></p>
                    <p style="text-align: center">
                        Agrani Bank Limited, Jahangirnagar University Branch <br />
                        Account Name: Weekend Program Department of Chemistry<br />
                        <b>Online Account Number: 0200015847985</b>
                    </p>
                </div>
                <table style="width: 100%; text-align: left; border: none">
                    <tbody>
                        <tr>
                            <td colspan="2">Student Name: <b>{{$student->user->name}}</b></td>
                        </tr>
                        <tr>
                            <td>Student ID: <b>{{$student->st_roll}}</b></td>
                            <td><b>Date:</b>
                                <span style="color: #6c757d;">
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">d</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">d</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">m</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">m</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">y</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">y</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">y</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">y</span>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td>Batch: <b>{{$student->semester->batch}}</b></td>
                            <td>Mobile: <b>{{$student->st_mobile}}</b></td>
                        </tr>
                        <tr>
                            <td>Semester</td>
                            <td><b>{{$transactions->first()->semester->sem_name}},
                                    {{$transactions->first()->semester->sem_year}}</b></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div>
                <div class="col-sm-12">
                    <table style="border: 1px solid black;border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="border: 1px solid black;border-collapse: collapse;"><b>Purpose</b>
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;"><b>Taka</b>
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;"><b>Ps</b>
                                </td>
                            </tr>
                            @foreach($transactions as $value)
                            <tr>
                                <td style="border: 1px solid black;border-collapse: collapse;">
                                    {{$value->tr_description}}
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;">{{$value->tr_payble}}
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;">00
                                </td>
                            </tr>
                            @endforeach

                            <tr>
                                <td style="border: 1px solid black;border-collapse: collapse;">
                                    <b>Total Payable Amount</b>
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;">
                                    <b>{{$semester_pay->payble}}</b>
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;"><b>00</b>
                                </td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid black;">Total Payable Amount in words:</td>
                                <td colspan="2" style="border: 1px solid black;border-collapse: collapse;">
                                    <b>{{$amountInWords}} Taka Only</b>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <p></p>
            <p></p>
            <p></p>
            <p></p>
            <div>
                <hr />
                <table width="100%">
                    <tbody>
                        <tr>
                            <td><b>Student</b>
                            </td>
                            <td><b>Cashier</b>
                            </td>
                            <td><b>Officer</b>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <p></p>
                <p style="text-align: center;"><b>Office Copy</b></p>
            </div>
        </div>
        <div class="vertical2"></div>
        <div class="column">
            <div>
                <div class="col-sm-9">
                    <p style="text-align: center"><b>Jahangirnagar University</b></p>
                    <p style="text-align: center"><b>{{$institute->program_short_name}} Program</b></p>
                    <p style="text-align: center">
                        Agrani Bank Limited, Jahangirnagar University Branch <br />
                        Account Name: Weekend Program Department of Chemistry<br />
                        <b>Online Account Number: 0200015847985</b>
                    </p>
                </div>
                <table style="width: 100%; text-align: left; border: none">
                    <tbody>
                        <tr>
                            <td colspan="2">Student Name: <b>{{$student->user->name}}</b></td>
                        </tr>
                        <tr>
                            <td>Student ID: <b>{{$student->st_roll}}</b></td>
                            <td><b>Date:</b>
                                <span style="color: #6c757d;">
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">d</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">d</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">m</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">m</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">y</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">y</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">y</span>
                                    <span
                                        style="border: 1px solid #6c757d; padding: 3px; display: inline-block;">y</span>
                                </span>

                            </td>
                        </tr>
                        <tr>
                            <td>Batch: <b>{{$student->semester->batch}}</b></td>
                            <td>Mobile: <b>{{$student->st_mobile}}</b></td>
                        </tr>
                        <tr>
                            <td>Semester</td>
                            <td><b>{{$transactions->first()->semester->sem_name}},
                                    {{$transactions->first()->semester->sem_year}}</b></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div>
                <div class="col-sm-12">
                    <table style="border: 1px solid black;border-collapse: collapse;">
                        <tbody>
                            <tr>
                                <td style="border: 1px solid black;border-collapse: collapse;"><b>Purpose</b>
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;"><b>Taka</b>
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;"><b>Ps</b>
                                </td>
                            </tr>
                            @foreach($transactions as $value)
                            <tr>
                                <td style="border: 1px solid black;border-collapse: collapse;">
                                    {{$value->tr_description}}
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;">{{$value->tr_payble}}
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;">00
                                </td>
                            </tr>
                            @endforeach

                            <tr>
                                <td style="border: 1px solid black;border-collapse: collapse;">
                                    <b>Total Payable Amount</b>
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;">
                                    <b>{{$semester_pay->payble}}</b>
                                </td>
                                <td style="border: 1px solid black;border-collapse: collapse;"><b>00</b>
                                </td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid black;">Total Payable Amount in words:</td>
                                <td colspan="2" style="border: 1px solid black;border-collapse: collapse;">
                                    <b>{{$amountInWords}} Taka Only</b>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <p></p>
            <p></p>
            <p></p>
            <p></p>
            <div>
                <hr />
                <table width="100%">
                    <tbody>
                        <tr>
                            <td><b>Student</b>
                            </td>
                            <td><b>Cashier</b>
                            </td>
                            <td><b>Officer</b>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <p></p>
                <p style="text-align: center;"><b>Bank Copy</b></p>
            </div>
        </div>
        <div class="clear"></div>
    </div>
</body>

</html>