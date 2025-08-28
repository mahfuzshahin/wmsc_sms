<!DOCTYPE html>
<html>

<head>
    <title>Report</title>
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
                <center><b>{{$institute->program_name}} ({{$institute->program_short_name}})</b> </center>

            </td>
        </tr>
        <tr>
            <td colspan=2>
                <center>List of students enrolled in the Session:<b> {{$data->first()->offer->semester->sem_name}}
                        {{$data->first()->offer->semester->sem_year}} </b></center>

            </td>
        </tr>
        <tr>
            <td>Course:<b> {{$data->first()->offer->course->c_no}}: {{$data->first()->offer->course->c_title}} </b></td>
            <td>Credit:<b> {{$data->first()->offer->course->c_credit}} </b></td>

        </tr>
        <tr>
            <td>Teacher: <b>{{$data->first()->offer->teacher->user->name}} </b></td>
            <td>Time: <b>{{$data->first()->offer->o_day}} {{$data->first()->offer->o_time}} </b></td>
        </tr>
        <tr>
            <td colspan=2>Total Student: <b>{{$data->count()}} </b></td>
        </tr>
    </table>
    <p></p>
    <table width="100%" border="1" align="center" cellpadding="4" bordercolor="#000000"
        style="border-collapse: collapse;">
        <tr>
            <th>Sl. No.</th>
            <th>Student id</th>
            <th>Name</th>
            <th>E-mail</th>
            <th>Mobile</th>
            <th>Batch</th>
        </tr>
        @forelse($data as $key=>$value)
        <tr>
            <td>{{++$key}}</td>
            <td>{{$value->student->st_roll}}</td>
            <td>{{$value->student->user->name}}</td>
            <td>{{$value->student->user->email}}</td>
            <td>{{$value->student->st_mobile}}</td>
            <td>{{$value->student->semester->batch}}</td>
        </tr>
        @empty
        @endforelse
    </table>
</body>

</html>