<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance Report</title>
    <style>
    /* body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background-color: #f9f9f9;
        color: #333;
    } */

    h1 {
        text-align: center;
        color: #555;
    }

    /* .attendance-container {
        max-width: 800px;
        margin: 0 auto;
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    } */

    .status-present {
        color: green;
        font-weight: bold;
    }

    .status-absent {
        color: red;
        font-weight: bold;
    }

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
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
            <tbody>
                <tr>
                    <td>Teacher</td>
                    <td>{{$attendances->first()->offer->teacher->user->name}}</td>
                    <td rowspan="3"><span class="pagenum"></span></td>
                </tr>
                <tr>
                    <td>Course Code and Title</td>
                    <td>{{$attendances->first()->offer->course->c_no}}:
                        {{$attendances->first()->offer->course->c_title}}</td>

                </tr>
                <tr>
                    <td>Semester</td>
                    <td>{{$attendances->first()->offer->semester->sem_name}}
                        {{$attendances->first()->offer->semester->sem_year}}</td>
                </tr>

            </tbody>
        </table>
    </footer>
    <div class="attendance-container">
        <h1>Student Attendance </h1>
        <p><strong>Student Name:</strong> {{$attendances->first()->enroll->student->user->name ?? ''}}</p>
        <p><strong>ID:</strong> {{$attendances->first()->enroll->student->st_roll ?? ''}}</p>
        <p><strong>Total Class:</strong> {{$attendances->count() ?? ''}}</p>
        <p><strong>Present:</strong> {{$attendances->where('status', 'present')->count()}}</p>
        <p><strong>Absent:</strong> {{$attendances->where('status', 'absent')->count()}}</p>
        <table width="100%" border="1" cellpadding="4" bordercolor="#000000" style="border-collapse: collapse;">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendances as $attendance)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{$attendance->date}}</td>
                    @if($attendance->status == 'present')
                    <td class="status-present">Present</td>
                    @else
                    <td class="status-absent">Absent</td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>