@extends('layouts.master')

@section('title', 'Update Offer')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">

            @component('common-components.breadcrumb')
            @slot('title') Offer @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Application @endslot
            @endcomponent

        </div>
        <!--end col-->
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Update Offer</h4>
                    <form class="" action="{{route('update.offer', $id)}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Semester</label>
                                    <select class="select2 form-control mb-3 custom-select" name="sem_id">
                                        <option value="{{$offers->sem_id}}">{{$offers->semester->sem_name}}
                                            {{$offers->semester->sem_year}}</option>
                                        @foreach($semesters as $value)
                                        <option value="{{$value->id}}">{{$value->sem_name}} {{$value->sem_year}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="o_day">Day of Week</label>
                                    <select class="select2 form-control mb-3 custom-select" name="o_day">
                                        <option value="{{$offers->o_day}}">{{$offers->o_day}}</option>
                                        <option value="Friday">Friday</option>
                                        <option value="Saturday">Saturday</option>
                                        <option value="Sunday">Sunday</option>
                                        <option value="Monday">Monday</option>
                                        <option value="Tuesday">Tuesday</option>
                                        <option value="Wednesday">Wednesday</option>
                                        <option value="Thursday">Thursday</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_roll">Time</label>
                                    <input type="time" name="o_time" class="form-control" id="o_time"
                                        value="{{$offers->o_time}}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="st_roll">Offer Cloase Date</label>
                                    <input type="date" name="offer_close_date" class="form-control"
                                        id="offer_close_date" value="{{$offers->offer_close_date}}" required="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="st_roll">Seat Limit</label>
                                    <input type="number" name="seat_limit" min="1" class="form-control" id="seat_limit"
                                        value="{{$offers->seat_limit}}" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="section">Section</label>
                                    <select class="select2 form-control mb-3 custom-select" name="section">
                                        <option value="{{$offers->section}}">{{$offers->section}}</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Course</label>
                                    <select class="select2 form-control mb-3 custom-select" name="c_id">
                                        <option value="{{$offers->c_id}}">
                                            {{$offers->course->c_no}}-{{$offers->course->c_title}}</option>
                                        @foreach($courses as $course)
                                        <option value="{{$course->id}}">{{$course->c_no}}-{{$course->c_title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Teacher</label>
                                    <select class="select2 form-control mb-3 custom-select" name="t_id">
                                        <option value="{{$offers->t_id}}">{{$offers->teacher->user->name}}</option>
                                        @foreach($teachers as $data)
                                        <option value="{{$data->id}}">{{$data->user->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="o_status">Status</label>
                                    <select class="select2 form-control mb-3 custom-select" name="o_status">
                                        <option value="{{$offers->o_status}}">
                                            {{$offers->o_status == 1 ? 'Current' : 'Previous'}}</option>
                                        <option value="1">Current</option>
                                        <option value="0">Previous</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12 text-right">
                                <button type="submit" class="btn btn-gradient-primary px-5 py-2">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
                <!--end card-body-->
            </div>
            <!--end card-->

        </div> <!-- end col -->

        <div class="col-lg-6">

        </div>
    </div> <!-- end row -->

</div><!-- container -->
@stop
@section('footerScript')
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