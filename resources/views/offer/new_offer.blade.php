@extends('layouts.master')

@section('title', 'New Offer')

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
                    <h4 class="mt-0 header-title">Add New Offer</h4>
                    <form class="" action="" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Semester</label>
                                    <select class="select2 form-control mb-3 custom-select" name="sem_id">
                                        @foreach($semesters as $value)
                                        <option value="{{$value->id}}">{{$value->sem_name}} {{$value->sem_year}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="o_day">Day of Week</label>
                                    <select class="select2 form-control mb-3 custom-select" name="o_day">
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="st_roll">Time</label>
                                    <input type="time" name="o_time" class="form-control" id="st_roll" required="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="st_roll">Offer Cloase Date</label>
                                    <input type="date" name="offer_close_date" class="form-control" id="st_roll"
                                        required="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="st_roll">Seat Limit</label>
                                    <input type="number" name="seat_limit" min="1" class="form-control" id="st_roll"
                                        required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="section">Section</label>
                                    <select class="select2 form-control mb-3 custom-select" name="section">
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Course</label>
                                    <select class="select2 form-control mb-3 custom-select" name="c_id">
                                        @foreach($courses as $course)
                                        <option value="{{$course->id}}">{{$course->c_no}}, {{$course->c_title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Teacher</label>
                                    <select class="select2 form-control mb-3 custom-select" name="t_id">
                                        @foreach($teachers as $data)
                                        <option value="{{$data->id}}">{{$data->user->name}} ({{$data->initial}})
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="o_status">Status</label>
                                    <select class="select2 form-control mb-3 custom-select" name="o_status">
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

        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>Code </th>
                                    <th>Title</th>
                                    <th>Teacher</th>
                                    <th>Semester</th>
                                    <th>Section</th>
                                    <th>Time</th>
                                    <th>Enrolled</th>
                                    <th>Seat Limit</th>
                                    <th>CLose Date</th>
                                    <th>Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($offers as $data)
                                <tr>
                                    <td>{{$data->course->c_no}}</td>
                                    <td>{{$data->course->c_title}}</td>
                                    <td>{{$data->teacher->user->name}}</td>
                                    <td>{{$data->semester->sem_name}} {{$data->semester->sem_year}}</td>
                                    <td>{{$data->section}}</td>
                                    <td>{{$data->o_time}}</td>
                                    <td>
                                        @php
                                        $posts= App\Models\Enroll::where('o_id', $data->id)->get();
                                        @endphp
                                        {{$posts->count()}}
                                    </td>
                                    <td>{{$data->seat_limit}}</td>
                                    <td>{{$data->offer_close_date}}</td>
                                    <td><a href="{{route('edit.offer',$data->id)}}"><i data-feather="edit-3"></a></i>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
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