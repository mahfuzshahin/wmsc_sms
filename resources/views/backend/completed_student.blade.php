@extends('layouts.master')

@section('title', 'Completed Students')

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
            @slot('title') Completed Students @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Student @endslot
            @endcomponent

        </div>
        <!--end col-->
    </div>
    <!-- end page title end breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{route('certificate.generate')}}" method="post">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-gradient-primary px-5 py-2">Generate Marksheet</button>
                    </form>
                    <p></p>
                    <table id="datatable" class="table table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th>Roll</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>Email</th>
                                <th>CGPA</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $data)

                            @if($data->completed_credit >=21)
                            <?php 
                                $non_major_courses = App\Models\Course::whereIn('course_type_id', [2,3])->pluck('id')->toArray();
                                $completed_non_major_credits = App\Models\Student::join('enrolls', 'enrolls.st_id', '=', 'students.id')
                                    ->join('offers', 'offers.id', '=', 'enrolls.o_id')
                                    ->join('courses', 'courses.id', '=', 'offers.c_id')
                                    ->whereIn('offers.c_id', $non_major_courses) // Filter non-major courses
                                    ->where('enrolls.en_status', '=', 'pass') // Filter only passed courses
                                    ->where('students.id', $data->id)
                                    ->sum('courses.c_credit');
                                    //dd($completed_non_major_credits)
                            ?>
                            @if($completed_non_major_credits >= 15)
                            <tr>
                                <td>{{$data->st_roll}}</td>
                                <td>{{$data->user->name}} </td>
                                <td>{{$data->st_mobile}} </td>
                                <td>{{$data->user->email}}</td>
                                <td>
                                    @if($data->cgpa)
                                    {{$data->cgpa}}
                                    @else
                                    Not Generate
                                    @endif
                                </td>
                                <td>
                                    @if($data->completed_semester)
                                    <a type="submit" href="{{route('marksheet', $data->id)}}"
                                        class="btn btn-gradient-primary px-5 py-2" target="_blank">Download Tabulation
                                        Sheet</a>
                                    @else
                                    Not Generate
                                    @endif
                                </td>
                            </tr>
                            @endif
                            @endif
                            @endforeach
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