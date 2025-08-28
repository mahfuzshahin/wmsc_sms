@extends('layouts.master')

@section('title', 'Show Enrollment')

@section('headerStyle')
<!-- DataTables -->
<link href="{{ URL::asset('plugins/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{ URL::asset('plugins/datatables/buttons.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
<!-- Responsive datatable examples -->
<link href="{{ URL::asset('plugins/datatables/responsive.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            @component('common-components.breadcrumb')
            @slot('title') Enrolled List @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Enrollments @endslot
            @endcomponent
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <table id="datatable" class="table table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Course</th>
                                <th>Code</th>
                                <th>Semester</th>
                                <th>Faculty</th>
                                <th>Time</th>
                                <th>Section</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($enrollments as $index=>$value)
                            <tr>
                                <td>{{++$index}}</td>
                                <td>{{$value->offer->course->c_title ?? ''}}</td>
                                <td>{{$value->offer->course->c_no ?? ''}}</td>
                                <td>{{$value->offer->semester->sem_name ?? ''}}
                                    {{$value->offer->semester->sem_year ?? ''}}</td>
                                <td>{{$value->offer->teacher->user->name ?? ''}}</td>
                                <td>{{$value->offer->o_time ?? ''}}</td>
                                <td>{{$value->offer->section ?? ''}}</td>
                                <td>{{$value->en_status}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">New Enrollment for
                        {{$students->user->name.', Roll: '.$students->st_roll.', Batch: '.$students->semester->batch}}
                    </h4>
                    <form action="{{route('store.course.enroll')}}" method="post">
                        @csrf
                        <table id="datatable" class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>Select</th>
                                    <th>Time</th>
                                    <th>Teacher</th>
                                    <th>Course Code</th>
                                    <th>Title</th>
                                    <th>Left Seat</th>
                                    <th>Semester</th>
                                    <th>Section</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($offers as $data)
                                <?php 
                                        $left_seat = App\Models\Enroll::where('o_id', $data->id)->get();
                                        $close_date = App\Models\Offer::where('offer_close_date', '>=', date('Y-m-d'))->get();
                                        //dd($left_seat->count());
                                ?>
                                @if($left_seat->count() < $data->seat_limit)
                                    <tr>
                                        <input type="hidden" name="t_id[{{$data->id}}]" value="{{$data->t_id}}">
                                        <input type="hidden" name="st_id[{{$data->id}}]" value="{{$st_id->id}}">
                                        <input type="hidden" name="sem_id[{{$data->id}}]" value="{{$data->sem_id}}">
                                        <input type="hidden" name="f_id[{{$data->id}}]" value="7">
                                        <input type="hidden" name="tr_status[{{$data->id}}]" value="Due">
                                        <input type="hidden" name="tr_description[{{$data->id}}]"
                                            value="{{$data->course->c_no}}">
                                        <input type="hidden" name="tr_payble[{{$data->id}}]"
                                            value="{{$fees->f_amount}}">
                                        <input type="hidden" name="en_status[{{$data->id}}]" value="enroll">
                                        <input type="hidden" name="created_at[{{$data->id}}]"
                                            value="<?php echo now(); ?>">
                                        <input type="hidden" name="updated_at[{{$data->id}}]"
                                            value="<?php echo now(); ?>">
                                        <td><input type="checkbox" name="o_id[{{$data->id}}]" class="form-control"
                                                id="st_roll" value="{{$data->id}}"></td>

                                        <td>{{$data->o_time}}</td>
                                        <td>{{$data->teacher->user->name}}</td>
                                        <td>{{$data->course->c_no}}</td>
                                        <td>{{$data->course->c_title}}</td>
                                        <td>
                                            {{$data->seat_limit - $left_seat->count()}}
                                        </td>
                                        <td>{{$data->semester->sem_name}} {{$data->semester->sem_year}}</td>
                                        <td>{{$data->section}}</td>
                                    </tr>
                                    @endif
                                    @endforeach
                            </tbody>
                        </table>
                        <button type="submit" class="btn btn-gradient-primary px-5 py-2">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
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
@if(Session::has('success'))
<script type="text/javascript">
$(function() {
    toastr.success("{{ Session::get('success') }}");
})
</script>
@endif
@if(Session::has('fail'))
<script type="text/javascript">
$(function() {
    toastr.error("{{ Session::get('fail') }}");
})
</script>
@endif
@stop