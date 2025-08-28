@extends('layouts.master')

@section('title', 'Attendance')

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
                    <h4 class="mt-0 header-title">Search Students for Attendance</h4>
                    <form action="{{ route('attendance') }}" method="get">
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="attendance_date">Select Date</label>
                                    <input type="date" name="date" id="attendance_date" class="form-control" required
                                        value="{{ $date ?? old('date', date('Y-m-d')) }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12 text-right">
                                <button type="submit" class="btn btn-gradient-primary px-5 py-2">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if(count($students) > 0)
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Attendance of {{$date}}</h4>
                    <form action="{{ route('attendance.store', $date) }}" method="post">
                        @csrf
                        <input type="hidden" name="offer_id" value="{{ request('o_id') }}">



                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="checkAll" class="form-control" style="height: 20px;">
                                    </th>
                                    <th>Student Name</th>
                                    <th>Roll Number</th>
                                    <th>Total Present</th>
                                    <th>Total Absent</th>
                                    <th>Mark</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
                                @php
                                $presentCount = \App\Models\Attendance::where('enroll_id', $student->id)
                                ->where('offer_id', request('o_id'))
                                ->where('status', 'present')
                                ->count();

                                $absentCount = \App\Models\Attendance::where('enroll_id', $student->id)
                                ->where('offer_id', request('o_id'))
                                ->where('status', 'absent')
                                ->count();
                                $totalClasses = $presentCount + $absentCount;
                                $attendancePercentage = $totalClasses > 0 ? ($presentCount / $totalClasses) *
                                100 : 0;
                                $attendanceMarks = round(($attendancePercentage / 100) * 10, 2);
                                @endphp
                                <tr>
                                    <td>
                                        <input type="hidden" name="attendance[{{ $student->id }}][enroll_id]"
                                            value="{{ $student->id }}">
                                        <input type="hidden" name="attendance[{{ $student->id }}][st_roll]"
                                            value="{{ $student->st_roll }}">
                                        <input type="hidden" class="attendance-status"
                                            name="attendance[{{ $student->id }}][status]" value="absent">
                                        <!-- <select name="attendance[{{ $student->id }}][status]" class="form-control">
                                            <option value="present">Present</option>
                                            <option value="absent">Absent</option>
                                        </select> -->
                                        <input type="checkbox" class="form-control attendance-checkbox"
                                            name="attendance[{{ $student->id }}][status]" value="present"
                                            id="attendance_{{ $student->id }}" style="height: 20px;">
                                    </td>
                                    <td>{{ $student->student->user->name }}</td>
                                    <td>{{ $student->st_roll }}</td>

                                    <td>{{ $presentCount }}</td>
                                    <td>{{ $absentCount }}</td>
                                    <td>{{ $attendanceMarks }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="text-right">
                            <button type="submit" class="btn btn-gradient-success px-5 py-2">Save Attendance</button>
                        </div>
                    </form>
                    <!-- <div class="text-right mt-4">
                        <a href="{{ route('attendance.report', ['offer_id' => request('o_id')]) }}"
                            class="btn btn-primary px-5 py-2">Generate Attendance Report</a>
                    </div> -->
                </div>
            </div>
            @endif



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
<script>
document.addEventListener("DOMContentLoaded", function() {
    const checkAll = document.getElementById("checkAll");
    const checkboxes = document.querySelectorAll(".attendance-checkbox");

    function updateCheckAllState() {
        const totalCheckboxes = checkboxes.length;
        const checkedCheckboxes = document.querySelectorAll(".attendance-checkbox:checked").length;

        checkAll.checked = totalCheckboxes === checkedCheckboxes;
    }
    checkAll.addEventListener("change", function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
            let hiddenInput = checkbox.previousElementSibling;
            hiddenInput.value = this.checked ? "present" : "absent";
        });
    });
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener("change", function() {
            let hiddenInput = this.previousElementSibling; // Hidden input field
            hiddenInput.value = this.checked ? "present" : "absent";
            updateCheckAllState();
        });
    });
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