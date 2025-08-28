@extends('layouts.master')

@section('title', 'Update Attendance')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            @component('common-components.breadcrumb')
            @slot('title') Attendance @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Application @endslot
            @endcomponent
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Attendance Report</h4>
                    <form action="{{ route('attendance.report.pdf') }}" method="get">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Semester</label>
                                    <select class="select2 form-control" name="sem_id" id="sem_id">
                                        <option>Select</option>
                                        @foreach($semesters as $value)
                                        <option value="{{$value->sem_id}}"
                                            {{ request('sem_id') == $value->sem_id ? 'selected' : '' }}>
                                            {{$value->semester->sem_name}} {{$value->semester->sem_year}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Course</label>
                                    <select class="select2 form-control" name="o_id" id="o_id">
                                        <option value="">Select Course</option>
                                        @foreach($courses as $course)
                                        <option value="{{$course->id}}"
                                            {{ request('o_id') == $course->id ? 'selected' : '' }}>
                                            {{ $course->course->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12 text-right">
                                <button type="submit" class="btn btn-gradient-primary px-5 py-2">Generate Attendance
                                    Report</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('footerScript')
<script type="text/javascript">
$(document).ready(function() {
    let semId = $("#sem_id").val();
    if (semId) {
        loadCourses(semId, "{{ request('o_id') }}");
    }

    $("#sem_id").change(function() {
        loadCourses($(this).val(), '');
    });

    function loadCourses(semId, selectedCourse) {
        $.ajax({
            url: "/getfinalcourseload/" + semId,
            method: 'GET',
            success: function(data) {
                $('#o_id').html(data.html);
                if (selectedCourse) {
                    $('#o_id').val(selectedCourse);
                }
            }
        });
    }
});
</script>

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