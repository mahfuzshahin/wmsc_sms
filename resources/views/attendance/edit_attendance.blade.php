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
            @slot('item2') <a href="{{ route('update.attendance') }}">Update Attendance</a> @endslot
            @endcomponent
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            @if(count($updatedAttendanceRecords) > 0)
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Attendance Update of {{$date}}</h4>
                    <form action="{{route('store.edit.attendance',[$offer_id, $date])}}" method="post">
                        @csrf
                        @method('PUT')
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>
                                    </th>
                                    <th>Student Name</th>
                                    <th>Roll Number</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($updatedAttendanceRecords as $student)
                                <tr>
                                    <td>
                                        <input type="hidden" name="attendance[{{ $student->enroll_id }}][enroll_id]"
                                            value="{{ $student->enroll_id }}">
                                        <input type="hidden" name="attendance[{{ $student->enroll_id }}][st_roll]"
                                            value="{{ $student->st_roll }}">
                                        <input type="hidden" class="attendance-status"
                                            name="attendance[{{ $student->enroll_id }}][status]"
                                            value="{{ $student->status == 'present' ? 'present' : 'absent' }}">

                                        <input type="checkbox" class="form-control attendance-checkbox"
                                            name="attendance[{{ $student->enroll_id }}][status]" value="present"
                                            id="attendance_{{ $student->enroll_id }}" style="height: 20px;"
                                            {{ $student->status == 'present' ? 'checked' : '' }}>
                                    </td>
                                    <td>{{ $student->enroll->student->user->name }}</td>
                                    <td>{{ $student->st_roll }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="text-right">
                            <button type="submit" class="btn btn-gradient-success px-5 py-2">Update Attendance</button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@stop

@section('footerScript')
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Handle individual checkbox click
    document.querySelectorAll(".attendance-checkbox").forEach(function(checkbox) {
        checkbox.addEventListener("change", function() {
            let hiddenInput = this.previousElementSibling; // Get the hidden input
            hiddenInput.value = this.checked ? "present" : "absent";

            // Uncheck "Check All" if any checkbox is unchecked
            if (!this.checked) {
                document.getElementById("checkAll").checked = false;
            }
        });
    });

    // Handle "Check All" functionality
    document.getElementById("checkAll").addEventListener("change", function() {
        let isChecked = this.checked;
        document.querySelectorAll(".attendance-checkbox").forEach(function(checkbox) {
            checkbox.checked = isChecked;
            checkbox.previousElementSibling.value = isChecked ? "present" : "absent";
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