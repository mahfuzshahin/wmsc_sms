<!DOCTYPE html>
<html>

<head>
    <style>
    @page {
        margin: 100px 25px;
    }

    .pagenum:before {
        content: counter(page);
    }

    footer {
        position: fixed;
        bottom: -60px;
        left: 0px;
        right: 0px;
        height: 50px;
        font-size: 10px !important;
        font-weight: bold;
        color: #000;
        text-align: center;
    }
    </style>
</head>

<body>
    <footer>
        <table width="100%">
            <tbody>
                <tr>
                    <td>Teacher</td>
                    <td>{{$data->first()->offer->teacher->user->name}}</td>
                    <td rowspan="3"><span class="pagenum"></span></td>
                </tr>
                <tr>
                    <td>Course Code and Title</td>
                    <td>{{$data->first()->offer->course->c_no}}: {{$data->first()->offer->course->c_title}}</td>

                </tr>
                <tr>
                    <td>Semester</td>
                    <td>{{$data->first()->offer->semester->sem_name}} {{$data->first()->offer->semester->sem_year}}</td>
                </tr>

            </tbody>
        </table>
    </footer>
    <main>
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

                </td>
            </tr>
            <tr>
                <td colspan=2>
                    <center>List of students enrolled in the Session:<b>
                            {{$data->first()->offer->semester->sem_name}}
                            {{$data->first()->offer->semester->sem_year}} </b></center>

                </td>
            </tr>
            <tr>
                <td>Course:<b> {{$data->first()->offer->course->c_no}}: {{$data->first()->offer->course->c_title}} </b>
                </td>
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
            <thead>
                <tr>
                    <th>Sl.</th>
                    <th>Roll</th>
                    <th>Name</th>
                    <th>ATT</th>
                    <th>CT</th>
                    <th>Quiz</th>
                    <th>Assignment</th>
                    <th>Presentation</th>
                    <th>Final</th>
                    <th>Total</th>
                    <th>GP</th>
                    <th>GL</th>
                </tr>
            </thead>
            @forelse($data as $key=>$value)
            <tbody>
                <tr>
                    <td>{{++$key}}</td>
                    <td>{{$value->student->st_roll}}</td>
                    <td>{{$value->student->user->name}}</td>
                    <td align="center">{{$value->attendance}}</td>
                    <td align="center">{{$value->class_test}}</td>
                    <td align="center">{{$value->quiz}}</td>
                    <td align="center">{{$value->assignment}}</td>
                    <td align="center">{{$value->presentation}}</td>
                    <td align="center">{{$value->present_status == 2 ? 'Absent' : $value->marks_final }}</td>
                    <td align="center">{{$value->marks_total}}</td>
                    <td align="center">{{$value->grade_point}} </td>
                    <td align="center">{{$value->grade_letter}} </td>
                </tr>
            </tbody>
            @empty
            @endforelse
        </table>
    </main>
</body>

</html>