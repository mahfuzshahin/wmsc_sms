<!DOCTYPE html>
<html>

<head>
    <title>Tabulation Sheet</title>
    <style>
    table {
        font-size: 10px;
    }

    td {
        font-size: 12px;
        line-height: 1.0;
    }
    </style>
</head>

<body>

    <table width="100%">
        <tr>
            <td colspan="2">
                <center>
                    <img src="https://sms.pm-asds.org/assets/images/logo-sm.png"
                        style="display: block;margin-left: auto;margin-right: auto;height: 80px; width: 96px;">

                </center>
                <br>
                <center>
                    <p><b>Jahangirnagar University</b></p>
                    <p><b>{{$institute->department_name}}</b></p>
                    <p><b>Savar, Dhaka</b></p>
                    <p><b>Masters in Applied Statistics and Data Science (ASDS) under Weakened Program</b></p>

                    <p><b>Tabulation Sheet</b></p>
                </center>
            </td>
        </tr>
    </table>
    <br>
    <table width="100%">
        <tr>
            <td colspan="2">
                <table width="80%" border="1" style="border-collapse:collapse; text-align:left">
                    <tr>
                        <th style="text-align:left">Student ID</th>
                        <td><b>{{$student->st_roll}}</b></td>
                    </tr>
                    <tr>
                        <th style="text-align:left">Registration No.</th>
                        <td>{{$student->reg_no}}</td>
                    </tr>
                    <tr>
                        <th style="text-align:left">Name</th>
                        <td><strong>{{$student->user->name}}</strong></td>
                    </tr>
                    <tr>
                        <th style="text-align:left">Father's Name</th>
                        <td><strong>{{$student->father_name ?? ''}}</strong></td>
                    </tr>
                    <tr>
                        <th style="text-align:left">Mother's Name</th>
                        <td><strong>{{$student->mother_name ?? ''}}</strong></td>
                    </tr>
                    <tr>
                        <th style="text-align:left">Starting Semester</th>
                        <td>{{$student->semester->sem_name}} {{$student->semester->sem_year}}</td>
                    </tr>
                    <tr>
                        <th style="text-align:left">Completion Semester</th>
                        <td>{{$student->semester_completion->sem_name}}-{{$student->semester_completion->sem_year}}</td>
                    </tr>
                    <tr>
                        <th style="text-align:left">Name of Hall</th>
                        <td>{{$student->hall->name}}</td>
                    </tr>
                </table>
            </td>
            <td colspan="2">
                <table width="100%" border="1" cellpadding="3" style="border-collapse:collapse;">
                    <thead>
                        <tr>
                            <th style="text-align:left;">Range of Marks</th>
                            <th>Letter Grade</th>
                            <th style="text-align:right;">Grade Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>80% and above</td>
                            <td style="text-align:center;">A+</td>
                            <td style="text-align:right;">4.00</td>
                        </tr>
                        <tr>
                            <td>75% to &lt; 80%</td>
                            <td style="text-align:center;">A</td>
                            <td style="text-align:right;">3.75</td>
                        </tr>
                        <tr>
                            <td>70% to &lt; 75%</td>
                            <td style="text-align:center;">A-</td>
                            <td style="text-align:right;">3.50</td>
                        </tr>
                        <tr>
                            <td>65% to &lt; 70%</td>
                            <td style="text-align:center;">B+</td>
                            <td style="text-align:right;">3.25</td>
                        </tr>
                        <tr>
                            <td>60% to &lt; 65%</td>
                            <td style="text-align:center;">B</td>
                            <td style="text-align:right;">3.00</td>
                        </tr>
                        <tr>
                            <td>55% to &lt; 60%</td>
                            <td style="text-align:center;">B-</td>
                            <td style="text-align:right;">2.75</td>
                        </tr>
                        <tr>
                            <td>50% to &lt; 55%</td>
                            <td style="text-align:center;">C+</td>
                            <td style="text-align:right;">2.50</td>
                        </tr>
                        <tr>
                            <td>45% to &lt; 50%</td>
                            <td style="text-align:center;">C</td>
                            <td style="text-align:right;">2.25</td>
                        </tr>
                        <tr>
                            <td>40% to &lt; 45%</td>
                            <td style="text-align:center;">D</td>
                            <td style="text-align:right;">2.00</td>
                        </tr>
                        <tr>
                            <td>Less than 40%</td>
                            <td style="text-align:center;">F</td>
                            <td style="text-align:right;">0.00</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>
    <br>
    <table width="100%" border="1" align="center" cellpadding="6" style="border-collapse:collapse;">
        <tr>
            <th>Course Code</th>
            <th>Course Title</th>
            <th>Semester</th>
            <th>Credit Hour</th>
            <th>Latter Grade</th>
            <th>Numeric Grade</th>
        </tr>
        @if($nc_course)
        <tr>
            <th colspan="6" style="text-align:left">Non-Credit Course</th>
        </tr>

        <tr>
            <td>{{$nc_course->offer->course->c_no}}</td>
            <td>{{$nc_course->offer->course->c_title}}</td>
            <td>{{$nc_course->offer->semester->sem_name}} {{$nc_course->offer->semester->sem_year}}</td>
            <td style="text-align:center;">3</td>
            <td style="text-align:center;">{{$nc_course->grade_letter}}</td>
            <td style="text-align:right;">{{$nc_course->grade_point}}</td>
        </tr>
        @endif
        <tr>
            <th colspan="6" style="text-align:left">Credit Courses</th>
        </tr>

        @foreach($courses as $data)
        <tr>
            <td>{{$data->offer->course->c_no}}</td>
            <td>{{$data->offer->course->c_title}}</td>
            <td>{{$data->offer->semester->sem_name}} {{$data->offer->semester->sem_year}}</td>
            <td style="text-align:center;">3</td>
            <td style="text-align:center;">{{$data->grade_letter}}</td>
            <td style="text-align:right;">{{$data->grade_point}}</td>
        </tr>
        @endforeach
        <?php
            $total_point = App\Models\Enroll::join('offers', 'offers.id','=', 'enrolls.o_id')
                                    ->join('courses', 'courses.id','=', 'offers.c_id')
                                    ->select(DB::raw("SUM(enrolls.grade_point) as point"))
                                    ->where('enrolls.en_status', '=', 'pass')
                                    ->where('enrolls.st_id', '=', $st_id)
                                    ->whereNotIn('courses.id', [1])
                                    ->first();
            $course_count = App\Models\Enroll::join('offers', 'offers.id','=', 'enrolls.o_id')
                                        ->join('courses', 'courses.id','=', 'offers.c_id')
                                        ->select('enrolls.*')
                                        ->where('enrolls.en_status', '=', 'pass')
                                        ->where('enrolls.st_id', '=', $st_id)
                                        ->whereNotIn('courses.id', [1])
                                        ->get();
            // dd($course_count->last());
            if($course_count->count() != 0)     
                $grade_point = number_format($total_point->point/$course_count->count(), 2);
            else{
                $grade_point = 'NA';
            }   
            ?>
        <tr>
            <td colspan="5" style="text-align:center;">CGPA
                @if($nc_course)
                (Except the Non-Credit Course WMSCIENC01)
                @endif
            </td>
            <td style="text-align:right;">{{$grade_point}}</td>
        </tr>
    </table>
    <p></p>
    <br>
    <br>
    <br>
    <table width="100%">
        <tr>
            <td colspan="2" width="20%">
                Member
            </td>
            <td colspan="2" width="20%">
                Member
            </td>
            <td colspan="2" width="20%">
                Member
            </td>
            <td colspan="2" width="20%">
                Member
            </td>
            <td colspan="2" width="20%" style="text-align: right;">
                Coordinator
            </td>
        </tr>
    </table>
</body>

</html>