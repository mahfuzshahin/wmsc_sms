@extends('layouts.master')

@section('title', 'In course Marks')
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
            @slot('title') Incourse Marks @endslot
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
                    <h4 class="mt-0 header-title">Department of Statistics </h4>
                    <h4 class="mt-0 header-title">Jahangirnagar University</h4>
                    <h4 class="mt-0 header-title">Weekend Masters in Applied Statistics and Data Science (WMSCIE) </h4>
                    <h4 class="mt-0 header-title">List of students enrolled in the Session:
                        {{$data->first()->offer->semester->sem_name}} {{$data->first()->offer->semester->sem_year}}
                    </h4>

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
                                        href="{{route('enrollment.report')}}?sem_id={{$data->first()->offer->sem_id}}&o_id={{$data->first()->o_id}}">Report
                                        Download</a></th>
                            </tr>
                            <tr>
                                <th>Marks Submission</th>
                                <th>
                                    @if($data->first()->offer->incourse_sub == NULL)
                                    <form action="{{route('incourse.submission', $data->first()->o_id)}}" method="post">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="incourse_sub" value="1">
                                        <button type="submit" class="btn btn-gradient-primary px-5 py-2">
                                            Submit
                                        </button>
                                    </form>
                                    @else
                                    <span class="badge badge-success">
                                        @if($data->first()->offer->incourse_ap == 1)
                                        Marks Approved
                                        @else
                                        Marks submiited
                                        @endif
                                    </span>

                                    @endif

                                </th>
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

                    <table id="" class="table table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Student id</th>
                                <th>Incourse Marks</th>
                                <th>Save</th>
                            </tr>
                        </thead>
                        @forelse($data as $key=>$value)
                        <form action="{{route('incourse.marks', $value->o_id)}}" method="post">
                            @csrf
                            @method('PUT')
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$value->student->st_roll}}</td>
                                <td>
                                    <input type="hidden" name="st_id" value="{{$value->st_id}}" />
                                    <input type="number" class="form_control" name="marks_incourse" min="0"
                                        max="{{$incourse_marks_limit}}" value="{{$value->marks_incourse}}">
                                </td>

                                <td>
                                    @if($value->offer->incourse_sub == NULL)
                                    <button type="submit" class="btn btn-gradient-primary">Save</button>
                                    @else
                                    <span class="badge badge-success">
                                        @if($value->offer->incourse_ap == 1)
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