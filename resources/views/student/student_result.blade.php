@extends('layouts.master')

@section('title', 'Student Result')

@section('headerStyle')
<!-- DataTables -->
<link href="{{ URL::asset('plugins/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{ URL::asset('plugins/datatables/buttons.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
<!-- Responsive datatable examples -->
<link href="{{ URL::asset('plugins/datatables/responsive.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
@stop

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            @component('common-components.breadcrumb')
            @slot('title') Student Result @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Student @endslot
            @endcomponent

        </div>
        <!--end col-->
    </div>
    <!-- end page title end breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @foreach($semester as $value)
                    <h4 class="mt-0 header-title">{{$value->sem_name}}
                        {{$value->sem_year}}</h4>
                    <table class="table table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th>Course Title</th>
                                <th>Course Code</th>
                                <th>Attendance</th>
                                <th>Class Test</th>
                                <th>Quiz</th>
                                <th>Assignment</th>
                                <th>Presentation</th>
                                <th>GP</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            
                             $courses = App\Models\Enroll::join('offers', 'offers.id','=', 'enrolls.o_id')
                                        ->join('courses', 'courses.id','=', 'offers.c_id')
                                        ->select('courses.*','enrolls.*')
                                        ->where('offers.sem_id',$value->id)
                                        // ->where('offers.final_ap',1)
                                        ->where('enrolls.st_id', $student->id)
                                        ->orderBy('courses.c_no')
                                        ->get();
                            ?>
                            @foreach($courses as $course)
                            <tr>
                                <td>{{$course->c_title}}</td>
                                <td>{{$course->c_no}}</td>
                                <td>{{$course->attendance}}</td>
                                <td>{{$course->class_test}}</td>
                                <td>{{$course->quiz}}</td>
                                <td>{{$course->assignment}}</td>
                                <td>{{$course->presentation}}</td>
                                <td>
                                    @if($course->teaching_evaluation)
                                    {{$course->grade_point}}
                                    @else
                                    <span>Not Yet</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                            <?php
                            $nc_course = App\Models\Course::where('course_type_id', 3)->select('id')->get();
                            //dd($nc_course);
                                $total_point = App\Models\Enroll::join('offers', 'offers.id','=', 'enrolls.o_id')
                                    ->join('courses', 'courses.id','=', 'offers.c_id')
                                    ->select('courses.*','enrolls.*')
                                    ->select(DB::raw("SUM(enrolls.grade_point) as point"), DB::raw("COUNT(enrolls.id) as total_course"))
                                    ->where('offers.sem_id',$value->id)
                                    ->where('offers.final_ap',1)
                                    ->whereNotIn('offers.c_id', $nc_course)
                                    ->where('enrolls.st_id', $student->id)
                                    ->first();
                               //dd($total_point->total_course);
                               //$count_course
                               if($total_point->total_course != 0)     
                                    $grade_point = number_format($total_point->point/$total_point->total_course, 2);
                                else{
                                    $grade_point = 'NA';
                                }
                               
                            //    if(in_array($grade_point, range(2.00, 2.24, 0.01))){
                            //         $grade = 'D';
                            //     }elseif(in_array($grade_point, range(2.25, 2.49, 0.01))){
                            //         $grade = 'C';
                            //     }elseif(in_array($grade_point, range(2.50, 2.74, 0.01))){
                            //         $grade = 'C+';
                            //     }elseif(in_array($grade_point, range(2.75, 2.99, 0.01))){
                            //         $grade = 'B-';
                            //     }elseif(in_array($grade_point, range(3.00, 3.24, 0.01))){
                            //         $grade = 'B';
                            //     }elseif(in_array($grade_point, range(3.25, 3.49, 0.01))){
                            //         $grade = 'B+';
                            //     }elseif(in_array($grade_point, range(3.50, 3.74, 0.01))){
                            //         $grade = 'A-';
                            //     }elseif(in_array($grade_point, range(3.75, 3.99, 0.01))){
                            //         $grade = 'A';
                            //     }elseif(in_array($grade_point, range(4.00, 4.00, 0.01))){
                            //         $grade = 'A+';
                            //     }elseif(in_array($grade_point, range(0.00, 1.99, 0.01))){
                            //         $grade = 'F';
                            //     }
                            ?>
                            <tr>
                                <td colspan="7"><b>Total</b></td>
                                <td><b>GPA: {{$grade_point}}</b></td>
                            </tr>
                        </tbody>
                    </table>
                    @endforeach
                </div>
            </div>
        </div> <!-- end col -->
    </div> <!-- end row -->


</div><!-- container -->

@stop

@section('footerScript')
<!-- Required datatable js -->
<script src="{{ URL::asset('plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/dataTables.bootstrap4.min.js')}}"></script>
<!-- Buttons examples -->
<script src="{{ URL::asset('plugins/datatables/dataTables.buttons.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/buttons.bootstrap4.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/jszip.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/pdfmake.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/vfs_fonts.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/buttons.html5.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/buttons.print.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/buttons.colVis.min.js')}}"></script>
<!-- Responsive examples -->
<script src="{{ URL::asset('plugins/datatables/dataTables.responsive.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/responsive.bootstrap4.min.js')}}"></script>
<script src="{{ URL::asset('assets/pages/jquery.datatable.init.js')}}"></script>
@stop