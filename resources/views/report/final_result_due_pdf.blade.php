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
                    <td colspan="2">
                        ____________________<br><br>
                        Pro-Vice Chancellor
                    </td>
                    <td colspan="2">
                        ___________<br><br>
                        Member,
                    </td>
                    <td colspan="2">
                        ___________<br><br>
                        Member,
                    </td>
                    <td colspan="2">
                        ___________<br><br>
                        Member,
                    </td>
                    <td colspan="2">
                        ___________<br><br>
                        Member,
                    </td>
                    <td colspan="2">
                        ____________________<br><br>
                        Coordinator, WMASDS
                    </td>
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
                    <center><b>{{collect($students)->first()->semester_completion->sem_name ?? ''}}
                            {{collect($students)->first()->semester_completion->sem_year ?? ''}}</b></center>
                </td>
            </tr>
            <tr>
                <td colspan=2>
                    <center><b>Final Result (
                            @php
                            $semesters = collect($students)->sortBy('sem_id')->groupBy('sem_id')->keys()->toArray();
                            $semestersWithSuffix = array_map(function ($number) {
                            if($number >= 11 && $number <= 13) { $suffix='th' ; } else { switch ($number % 10) { case 1:
                                $suffix='st' ; break; case 2: $suffix='nd' ; break; case 3: $suffix='rd' ; break;
                                default: $suffix='th' ; } } return $number . $suffix; }, $semesters); echo implode(', ', $semestersWithSuffix);
                            @endphp
                            Batch)
                        </b></center>
                </td>
            </tr>
        </table>
        <p></p>
        <table width="100%" border="1" align="center" cellpadding="4" bordercolor="#000000"
            style="border-collapse: collapse;">
            <thead>
                <tr>
                    <th align="center">Serial
                        No.
                    </th>
                    <th align="center">Hall Name</th>
                    <th align="center">Student ID</th>
                    <th align="center">Registration No</th>
                    <th align="center">Student Name</th>
                    <th align="center">Obtained CGPA</th>
                </tr>
            </thead>
            @foreach($students as $key=>$value)
            <tbody>
                <tr>
                    <td align="center">{{$loop->iteration}}</td>
                    <td>{{$value->hall->name ?? ''}}</td>
                    <td align="center">{{$value->st_roll}}</td>
                    <td align="center">{{$value->reg_no}}</td>
                    <td>{{$value->user->name ?? ''}}</td>
                    <td align="center">{{$value->cgpa}}</td>
                </tr>
            </tbody>
            @endforeach
        </table>
    </main>
</body>

</html>