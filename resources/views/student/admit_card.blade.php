<!DOCTYPE html>
<html>

<head>
    <title>Admit Card</title>
</head>

<body>
    <center>
        <img src="https://sms.pm-asds.org/assets/images/logo-sm.png"
            style="display: block;margin-left: auto;margin-right: auto;height: 128px; width: 128px;">

    </center>

    <table width="100%" border="0" align="center" cellpadding="4" bordercolor="#000000">

        <tr>
            <td colspan=2>
                <center>{{$institute->department_name}} </center>
            </td>
        </tr>
        <tr>
            <td colspan=2>
                <center>{{$institute->institute_name}} </center>
            </td>
        </tr>
        <tr>
            <td colspan=2>
                <center> {{$institute->program_name}} ({{$institute->program_short_name}}) </center>

            </td>
        </tr>
        <tr>
            <td colspan=2>
                <h3>
                    <center>
                        <u><a class="btn btn-primary" style="background-color: green">Admit Card<a></u>
                    </center>
                </h3>
            </td>
        </tr>
        <tr>
            <td>Semester:
            </td>
            <td>{{$semester->sem_name}} {{$semester->sem_year}}
            </td>
        </tr>
        <tr>
            <td>Name:
            </td>
            <td>{{Auth::user()->name}}
            </td>
        </tr>
        <tr>
            <td>Roll:
            </td>
            <td>{{$student->st_roll}}
            </td>
        </tr>
        <tr>
            <td>Intake:
            </td>
            <td>{{$student->semester->sem_name}} {{$student->semester->sem_year}}
            </td>
        </tr>
        <tr>
            <td>Payment Status:
            </td>
            <td>
                @if($total_payble == $total_due)
                Paid
                @else
                Due
                @endif
            </td>
        </tr>

    </table>

    <p></p>
    <br>
    <table width="100%" border="1" align="center" cellpadding="4" bordercolor="#000000"
        style="border-collapse: collapse;">
        <tr>
            <th>Course Code</th>
            <th>Course Title</th>
            <th>Teacher</th>
        </tr>
        @forelse($data as $key=>$value)
        <tr>
            <td>{{$value->offer->course->c_no}}</td>
            <td>{{$value->offer->course->c_title}}</td>
            <td>{{$value->offer->teacher->user->name}}</td>
        </tr>
        @empty
        @endforelse
    </table>
    <p></p>
    <br>
    <table width="100%" border="0" align="center" cellpadding="4" bordercolor="#000000">
        <tr>
            <td></td>
        </tr>
        <tr>
            <td></td>
        </tr>
        <tr>
            <td style="text-align:right;">Program Coordinator</td>
        </tr>

    </table>
    <br>
    <table width="100%" border="0" align="center" cellpadding="4" bordercolor="#000000">
        <tr>
            <td>
                <center>
                    <img src="data:image/png;base64,{{ base64_encode($qrCode) }}"
                        style="display: block;margin-left: auto;margin-right: auto;height: 128px; width: 128px; align:center"
                        alt="QR Code">
                    <br>
                    <p>Scan for Verification</p>
                </center>
            </td>
        </tr>

    </table>
    <div>

    </div>

</body>

</html>