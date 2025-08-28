<!DOCTYPE html>
<html>

<head>
    <title>Attendance Report</title>
    <style>
    body {
        font-family: Arial, sans-serif;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 4px;
        text-align: left;
    }

    th {
        background-color: #f2f2f2;
    }
    </style>
</head>

<body>
    <h2 style="text-align: center;">Attendance Report</h2>
    <p><strong>Semester:</strong> {{ $offer->semester->sem_name }} {{ $offer->semester->sem_year }}</p>
    <p><strong>Course:</strong> {{ $offer->course->c_title }}</p>
    <p><strong>Generated Date:</strong> {{ date('Y-m-d') }}</p>
    <p><strong>Taken Class:</strong> {{ $totalClasses }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                @foreach($dates as $date)
                <th>
                    <span>{{ \Carbon\Carbon::parse($date)->format('d-m-y') }}</span>
                </th>
                @endforeach
                <th>P</th>
                <th>A</th>
            </tr>
        </thead>
        <tbody>
            @foreach($studentsData as $student_id => $data)
            @php
            $student = $data['enroll']->student->user ?? null; // Student user details
            @endphp
            <tr>
                <td>{{ $data['enroll']->st_roll ?? 'N/A' }}</td>

                @foreach($dates as $date)
                @php
                $attendance = $data['records']->where('date', $date)->first();
                @endphp
                <td style="color: {{ $attendance && $attendance->status == 'present' ? 'green' : 'red' }}">
                    {{ $attendance && $attendance->status == 'present' ? 'P' : 'A' }}
                </td>
                @endforeach

                <td>{{ $data['presentCount'] }}</td>
                <td>{{ $data['absentCount'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>