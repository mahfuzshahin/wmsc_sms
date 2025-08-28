@extends('layouts.master')

@section('title', 'Update Course Outline')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">

            @component('common-components.breadcrumb')
            @slot('title') Course Outline @endslot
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
                    <h4 class="mt-0 header-title">Course Outline</h4>
                    <form class="" action="{{route('edit.course.outline', $id)}}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Course</label>
                                    <input type="text" name="o_time" class="form-control" id="o_time"
                                        value="{{$offers->course->c_no}}-{{$offers->course->c_title}}" readonly="1">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Semester</label>
                                    <input type="text" name="o_time" class="form-control" id="o_time"
                                        value="{{$offers->semester->sem_name}} {{$offers->semester->sem_year}}"
                                        readonly="1">

                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="o_day">Day of Week</label>
                                    <input type="text" name="o_time" class="form-control" id="o_time"
                                        value="{{$offers->o_day}}" readonly="1">

                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_roll">Time</label>
                                    <input type="time" name="o_time" class="form-control" id="o_time"
                                        value="{{$offers->o_time}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="section">Section</label>
                                    <input type="text" name="o_time" class="form-control" id="o_time"
                                        value="{{$offers->section}}" readonly="1">

                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="section">Course Outline</label>
                                    <input type="file" name="course_outline" class="form-control" id="course_outline">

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