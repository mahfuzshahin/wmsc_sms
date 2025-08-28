@extends('layouts.master')

@section('title', 'Final Marks')
@section('headerStyle')
<style>
.table td,
.table th {
    padding:
        0.25rem !important;
}
</style>
@stop
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            @component('common-components.breadcrumb')
            @slot('title') Final Marks @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Application @endslot
            @endcomponent
        </div>
        <!--end col-->
    </div>
    <div class="row text-center">
        <div class="col-lg-12">
            <div class="card">
                <h4 class="mt-1 header-title">Semester:
                    {{$data->first()->offer->semester->sem_name}} {{$data->first()->offer->semester->sem_year}},
                    Course: {{$data->first()->offer->course->c_title}}({{$data->first()->offer->course->c_no}}),
                    Section: {{$data->first()->offer->section}},
                    Student: {{$data->count()}}
                </h4>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-3">
                            <a class="btn btn-gradient-primary px-5 py-2"
                                href="{{route('final.report')}}?sem_id={{$data->first()->offer->sem_id}}&o_id={{$data->first()->o_id}}">Report
                                Download</a>
                        </div>
                        <div class="col-lg-3">
                            <a class="btn btn-gradient-primary px-5 py-2"
                                href="{{route('generate.attendance.marks')}}?sem_id={{$data->first()->offer->sem_id}}&o_id={{$data->first()->o_id}}">Attendance
                                Update</a>
                        </div>
                        <div class="col-lg-3">
                            @if($data->first()->offer->final_sub != NULL)
                            @if($data->first()->offer->grade_sheet == NULL)
                            <!-- <a class="btn btn-gradient-primary px-5 py-2"
                                href="{{route('grade.sheet', $data->first()->offer->id)}}">
                                Upload Grade Sheet</a> -->
                            @else
                            <a class="btn btn-gradient-primary px-5 py-2"
                                href="{{url('/grade_sheet',$data->first()->offer->grade_sheet)}}">
                                Download Grade Sheet</a>
                            @endif
                            @endif
                        </div>
                        <div class="col-lg-3">
                            @if($data->first()->offer->final_sub == NULL)
                            <form action="{{route('final.marks.submission', $data->first()->o_id)}}" method="post">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="final_sub" value="1">
                                <button type="submit" class="btn btn-gradient-primary px-5 py-2">
                                    Submit
                                </button>
                            </form>
                            @else
                            <span class="badge badge-success">
                                @if($data->first()->offer->final_ap == 1)
                                Marks Approved
                                @else
                                Marks submiited
                                @endif
                            </span>
                            @endif
                        </div>
                    </div>

                </div>
                <!--end card-body-->
            </div>
            <!--end card-->

        </div> <!-- end col -->

    </div> <!-- end row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="" class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Roll</th>
                                    <th>Name</th>
                                    <th>AT</th>
                                    <th>CT</th>
                                    <th>Quiz</th>
                                    <th>Assignment</th>
                                    <th>Presentation</th>
                                    <th>PS</th>
                                    <th>Final</th>
                                    <th>Total</th>
                                    <th>GP</th>
                                    <!-- <th>GL</th> -->
                                    <th>Save</th>
                                </tr>
                            </thead>
                            @forelse($data as $key=>$value)
                            <form action="{{route('final.marks', $value->o_id)}}" method="post">
                                @csrf
                                @method('PUT')
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{$value->student->st_roll}}</td>
                                    <td>{{$value->student->user->name}}</td>
                                    <td>
                                        <input type="hidden" step="0.50" class="form-control" name="attendance"
                                            min="0.00" max="10" value="{{$value->attendance}}">
                                        {{$value->attendance}}
                                    </td>
                                    <td>
                                        @if($value->offer->final_sub == 1)
                                        {{$value->class_test}}
                                        @else
                                        <input type="number" step="0.5" class="form-control" name="class_test"
                                            min="0.00" max="15" value="{{$value->class_test}}">
                                        @endif
                                    </td>
                                    <td>
                                        @if($value->offer->final_sub == 1)
                                        {{$value->quiz}}
                                        @else
                                        <input type="number" step="0.5" class="form-control" name="quiz" min="0.00"
                                            max="10" value="{{$value->quiz}}">
                                        @endif
                                    </td>
                                    <td>
                                        @if($value->offer->final_sub == 1)
                                        {{$value->assignment}}
                                        @else
                                        <input type="number" step="0.5" class="form-control" name="assignment"
                                            min="0.00" max="10" value="{{$value->assignment}}">
                                        @endif
                                    </td>
                                    <td>
                                        @if($value->offer->final_sub == 1)
                                        {{$value->presentation}}
                                        @else
                                        <input type="number" step="0.5" class="form-control" name="presentation"
                                            min="0.00" max="15" value="{{$value->presentation}}">
                                        @endif
                                    </td>
                                    <td>
                                        @if($value->offer->final_sub == 1)
                                        {{ $value->present_status == 1 ? 'Present' : 'Absent' }}
                                        @else
                                        <select name="present_status" onchange="disableField(this, '{{ $value->id }}')"
                                            class="form-control menu">
                                            @if($value->present_status != NULL)
                                            <option value="{{$value->present_status}}">
                                                {{ $value->present_status == 1 ? 'P' : 'A' }}
                                            </option>
                                            @endif
                                            <option value="1">P</option>
                                            <option value="2">A</option>
                                        </select>
                                        @endif
                                    </td>
                                    <td>
                                        @if($value->offer->final_sub == 1)
                                        {{$value->marks_final}}
                                        @else
                                        <input type="hidden" name="st_id" value="{{$value->st_id}}" />
                                        <input type="number" step="0.5" class="form-control marks_final"
                                            name="marks_final" id="field_{{ $value->id }}" min="0.00" max="40"
                                            value="{{$value->marks_final}}"
                                            {{ $value->present_status === '2' ? 'disabled' : ''}}>
                                        @endif
                                    </td>
                                    <td>
                                        {{$value->marks_total}}
                                    </td>
                                    <td>
                                        {{$value->grade_point}}
                                    </td>
                                    <!-- <td>
                                        {{$value->grade_letter}}
                                    </td> -->

                                    <td>
                                        @if($value->offer->final_sub == NULL)
                                        <button type="submit" class="btn btn-gradient-primary">Save</button>
                                        @else
                                        <span class="badge badge-success">
                                            @if($value->offer->final_ap == 1)
                                            Marks Approved
                                            @else
                                            Marks submiited
                                            @endif
                                        </span>

                                        @endif
                                    </td>
                            </form>
                            </tr>

                            @empty
                            @endforelse
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> <!-- end col -->
    </div> <!-- end row -->

</div><!-- container -->
@stop
@section('footerScript')


<script type="text/javascript">
function disableField(selectElement, itemId) {
    var field = document.getElementById('field_' + itemId);
    if (selectElement.value === "1") {
        field.disabled = false;
    } else {
        field.disabled = true;
    }
}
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