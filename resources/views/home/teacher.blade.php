@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">

            @component('common-components.breadcrumb')
            @slot('title') Dashboard @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Application @endslot
            @endcomponent

        </div>
        <!--end col-->
    </div>
    <!-- end page title end breadcrumb -->

    <div class="row justify-content-center">
        <div class="col-12">

            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Class Schedule</h4>
                    <div class="table-responsive">
                        <table id="" class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>Course</th>
                                    <th>Time</th>
                                    <th>Section</th>
                                    <th>Semester</th>
                                    <th>Total Student</th>
                                    <th>Course Outline</th>
                                    <th>Update Course outline</th>
                                    <th>Student</th>
                                    <th>Marks Entry</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($offers as $data)
                                <tr>
                                    <td>{{$data->course->c_no}}</td>
                                    <td>{{$data->o_day}} {{$data->o_time}}</td>
                                    <td>{{$data->section}}</td>
                                    <td>{{$data->semester->sem_name}} {{$data->semester->sem_year}}</td>
                                    <td>
                                        @php
                                        $posts= App\Models\Enroll::where('o_id', $data->id)->get();
                                        @endphp
                                        {{$posts->count()}}
                                    </td>
                                    <td>
                                        @if($data->course_outline != NULL)
                                        <a href="{{url('/course_outline',$data->course_outline)}}"
                                            class="btn btn-gradient-primary" target="_blank">Download</a>
                                        @else
                                        Not Uploaded
                                        @endif
                                    </td>

                                    <td><a href="{{route('update.course.outline',$data->id)}}"
                                            class="btn btn-gradient-primary">Update</a></td>
                                    <td><a href="{{route('course.enrolled.student',$data->id)}}"
                                            class="btn btn-gradient-primary">Download</a></td>
                                    <td><a href="/final-course-student?sem_id={{$data->sem_id}}&o_id={{$data->id}}"
                                            class="btn btn-gradient-primary">Marks Entry</a></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> <!-- end col -->

    </div>
    <!--end row-->

</div>
@stop