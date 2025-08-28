@extends('layouts.master')

@section('title', 'Final Student')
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
            @slot('title') Final Student @endslot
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
                    <h4 class="mt-0 header-title">Final Marks</h4>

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
                                <th>Total Student: {{$data->count()}}</th>
                                <th><a class="btn btn-gradient-primary px-5 py-2"
                                        href="{{route('final.report')}}?sem_id={{$data->first()->offer->sem_id}}&o_id={{$data->first()->o_id}}">Report
                                        Download</a></th>
                            </tr>
                            <tr>
                                <th>Marks Approval </th>
                                <th>
                                    @if($data->first()->offer->final_sub == NULL)
                                    <span class="badge badge-danger">Please Marks Resubmit</span>
                                    @elseif($data->first()->offer->final_ap == NULL)
                                    <form action="{{route('final.marks.approval', $data->first()->o_id)}}"
                                        method="post">
                                        @csrf
                                        @method('PUT')
                                        <select class="form-control" name="final_ap">
                                            <option value="1">Approved</option>
                                            <option value="">Reject</option>
                                        </select>
                                        <button type="submit" class="btn btn-gradient-primary px-5 py-2">
                                            Submit
                                        </button>
                                    </form>

                                    @else
                                    <span class="badge badge-success">Marks Approved</span>
                                    @endif
                                </th>
                            </tr>
                            <tr>
                                <th>Result Summary</th>
                                <td>
                                    @foreach($result_summery as $result)
                                    <b>{{$result->grade_letter}}:{{$result->count}},</b>
                                    @endforeach
                                </td>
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
                                <th>Roll</th>
                                <th>Name</th>
                                <th>ATT</th>
                                <th>CT</th>
                                <th>Quiz</th>
                                <th>Assignment</th>
                                <th>Presentation</th>
                                <th>Final</th>
                                <th>Total</th>
                                <th>GP</th>
                                <th>Grade Letter</th>
                            </tr>
                        </thead>
                        @forelse($data as $value)
                        <tr>
                            <td>{{$value->student->st_roll}}</td>
                            <td>{{$value->student->user->name}}</td>
                            <td>{{$value->attendance}}</td>
                            <td>{{$value->class_test}}</td>
                            <td>{{$value->quiz}}</td>
                            <td>{{$value->assignment}}</td>
                            <td>{{$value->presentation}}</td>
                            <td>{{$value->present_status == 2 ? 'Absent' : $value->marks_final }}</td>
                            <td>{{$value->marks_total}}</td>
                            <td>{{$value->grade_point}} </td>
                            <td>{{$value->grade_letter}} </td>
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