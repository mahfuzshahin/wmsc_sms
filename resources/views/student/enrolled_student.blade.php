@extends('layouts.master')

@section('title', 'Student Search')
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
            @slot('title') Student Report @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Application @endslot
            @endcomponent

        </div>
        <!--end col-->
    </div>
    <div class="row text-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">{{$institute->department_name}} </h4>
                    <h4 class="mt-0 header-title">{{$institute->institute_name}}</h4>
                    <h4 class="mt-0 header-title"> {{$institute->program_name}} ({{$institute->program_short_name}})
                    </h4>
                    <h4 class="mt-0 header-title">List of students enrolled in the Session:
                        {{$data->first()->offer->semester->sem_name}} {{$data->first()->offer->semester->sem_year}}
                    </h4>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="text-align:left;">

                            <tr>
                                <th>Course: {{$data->first()->offer->course->c_no}}:
                                    {{$data->first()->offer->course->c_title}}</th>
                                <th>Credit: {{$data->first()->offer->course->c_credit}}</th>
                            </tr>
                            <tr>
                                <th>Teacher: {{$data->first()->offer->teacher->user->name}}</th>
                                <th>Time: {{$data->first()->offer->o_day}} {{$data->first()->offer->o_time}}</th>
                            </tr>
                            <tr>
                                <th>Section: {{$data->first()->offer->section}} ,Total Student: {{$data->count()}}</th>
                                <th><a class="btn btn-gradient-primary px-5 py-2"
                                        href="{{route('enrollment.report')}}?sem_id={{$data->first()->offer->sem_id}}&o_id={{$data->first()->o_id}}">Report
                                        Download</a></th>
                            </tr>

                        </table>
                        <!--end /table-->
                    </div>
                    <!--end /tableresponsive-->


                </div>
                <!--end card-body-->
            </div>
            <!--end card-->

        </div> <!-- end col -->

    </div> <!-- end row -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <table id="datatable" class="table table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th>Student id</th>
                                <th>Name</th>
                                <th>E-mail</th>
                                <th>Mobile</th>
                                <th>Intake</th>
                            </tr>
                        </thead>
                        @forelse($data as $value)
                        <tr>
                            <td>{{$value->student->st_roll}}</td>
                            <td>{{$value->student->user->name ?? ''}}</td>
                            <td>{{$value->student->user->email ?? ''}}</td>
                            <td>{{$value->student->st_mobile}}</td>
                            <td>{{$value->student->semester->sem_name}} {{$value->student->semester->sem_year}}</td>
                        </tr>
                        @empty
                        @endforelse
                        <tbody>

                        </tbody>
                    </table>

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