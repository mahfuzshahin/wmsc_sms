<!DOCTYPE html>
<html>

<head>
    <title>Report</title>
    <style>
    @page {
        /* margin: 100px 25px; */
        margin-top: 10mm;
        margin-right: 10mm;
        margin-bottom: 10mm;
        margin-left: 10mm;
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
                    <td>Semester</td>
                    <td>{{$data->first()->offer->semester->sem_name}} {{$data->first()->offer->semester->sem_year}}</td>
                    <td rowspan="3"><span class="pagenum"></span></td>
                </tr>
            </tbody>
        </table>
    </footer>
    <main>
        <table width="100%" border="1" align="center" cellpadding="4" bordercolor="#000000"
            style="border-collapse: collapse;">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Course Code</th>
                    <th>Course Title</th>
                    <th>Teacher</th>
                    <th>Semester Name</th>
                    <th>CH</th>
                    <th>LG</th>
                    <th>GP</th>
                </tr>
            </thead>

            @forelse($data as $value)
            <tbody>
                <tr>
                    <td>{{$value->st_roll}}</td>
                    <td>{{$value->offer->course->c_no}}</td>
                    <td>{{$value->offer->course->c_title}}</td>
                    <td>{{$value->offer->teacher->initial}}</td>
                    <td>{{$value->offer->semester->sem_name}}-{{$value->offer->semester->sem_year}}</td>
                    <td>{{$value->offer->course->c_credit}}</td>
                    <td>{{$value->grade_letter}}</td>
                    <td>{{$value->grade_point}}</td>
                </tr>
            </tbody>


            @empty
            @endforelse

        </table>
    </main>
</body>

</html>