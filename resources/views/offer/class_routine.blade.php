@extends('layouts.master')

@section('title', 'Class Routine')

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
            @slot('title') Class Routine @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Class Routine @endslot
            @endcomponent

        </div>
        <!--end col-->
    </div>
    <!-- end page title end breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Semester: {{$offers->first()->semester->sem_name}}
                        {{$offers->first()->semester->sem_year}}</h4>

                    <table id="" class="table table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Teacher</th>
                                <th>Time</th>
                                <th>Section</th>
                                <th>Total Student</th>
                            </tr>
                        </thead>


                        <tbody>
                            @foreach($offers as $data)
                            @if($data->section == 'A')
                            <tr style="background-color: red;color:white">
                                <td>{{$data->course->c_no}}</td>
                                <td>{{$data->teacher->user->name}}</td>
                                <td>{{$data->o_day}} {{$data->o_time}}</td>
                                <td>{{$data->section}}</td>
                                <td>
                                    @php
                                    $posts= App\Models\Enroll::where('o_id', $data->id)->get();
                                    @endphp
                                    {{$posts->count()}}
                                </td>
                            </tr>
                            @else
                            <tr style="background-color: green;color:white">
                                <td>{{$data->course->c_no}}</td>
                                <td>{{$data->teacher->user->name}}</td>
                                <td>{{$data->o_day}} {{$data->o_time}}</td>
                                <td>{{$data->section}}</td>
                                <td>
                                    @php
                                    $posts= App\Models\Enroll::where('o_id', $data->id)->get();
                                    @endphp
                                    {{$posts->count()}}
                                </td>
                            </tr>
                            @endif
                            @endforeach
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