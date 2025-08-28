@extends('layouts.master')

@section('title', 'Dashboard')

@section('headerStyle')
<!-- jvectormap -->
<link href="{{ URL::asset('plugins/jvectormap/jquery-jvectormap-2.0.2.css')}}" rel="stylesheet">
@stop

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">

            @component('common-components.breadcrumb')
            @slot('title') Dashboard @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Application @endslot
            @endcomponent

        </div>
        <!--end col-->
    </div>
    <!-- end page title end breadcrumb -->
    <!--end row-->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body  met-pro-bg">
                    <div class="met-profile">
                        <div class="row">
                            <div class="col-lg-4 align-self-center mb-3 mb-lg-0">
                                <div class="met-profile-main">
                                    <div class="met-profile-main-pic">
                                        <img src="{{url('/profile_picture/',$student->user->picture)}}"
                                            style="height: 128px; width: 128px;" alt="" class="rounded-circle">

                                    </div>
                                    <div class="met-profile_user-detail">
                                        <h5 class="met-user-name text-dark">{{$student->user->name}}</h5>
                                        <p class="mb-0 met-user-name-post">Intake: {{$student->semester->sem_name}}
                                            {{$student->semester->sem_year}}</p>
                                    </div>
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-lg-4 ml-auto">
                                <ul class="list-unstyled personal-detail">
                                    <li class="text-dark"><i class="dripicons-user mr-2 text-info font-18"></i> <b> ID
                                        </b> : {{$student->st_roll}}</li>
                                    <li class="text-dark"><i class="dripicons-phone mr-2 text-info font-18"></i> <b>
                                            phone </b> : {{$student->st_mobile}}</li>
                                    <li class="mt-2 text-dark"><i
                                            class="dripicons-mail text-info font-18 mt-2 mr-2"></i> <b> Email </b> :
                                        {{$student->user->email}}</li>

                                    <li class="mt-2 text-dark"><i
                                            class="dripicons-dots-3 text-info font-18 mt-2 mr-2"></i> <b>Program</b>
                                        : WMSCIE</li>
                                    <li class="mt-2 text-dark"><i
                                            class="dripicons-dots-3 text-info font-18 mt-2 mr-2"></i> <b>Department</b>
                                        : English</li>
                                    <li class="mt-2 text-dark"><i
                                            class="dripicons-dots-3 text-info font-18 mt-2 mr-2"></i> <b>Hall</b>
                                        :
                                        @if($student->hall_id)
                                        {{$student->hall->name}}
                                        @endif
                                    </li>
                                    <!-- <li class="mt-2 text-dark"><i
                                            class="dripicons-dots-3 text-info font-18 mt-2 mr-2"></i> <b>Current
                                            CGPA</b>
                                        : @if($total != 0)
                                        {{number_format($total / $credit,2)}}
                                        @else
                                        Not Yet
                                        @endif
                                    </li> -->
                                </ul>

                            </div>
                            <!--end col-->
                        </div>
                        <!--end row-->
                    </div>
                    <!--end f_profile-->
                </div>
                <!--end card-body-->
                <div class="card-body">
                    <ul class="nav nav-pills mb-0" id="pills-tab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="general_detail_tab" data-toggle="pill"
                                href="#general_detail">Enrolled</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="activity_detail_tab" data-toggle="pill"
                                href="#activity_detail">Payment</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="settings_detail_tab" data-toggle="pill"
                                href="#settings_detail">Profile</a>
                        </li>
                    </ul>
                </div>
                <!--end card-body-->
            </div>
            <!--end card-->
        </div>
        <!--end col-->
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-md-12">
            <div class="tab-content detail-list" id="pills-tabContent">
                <div class="tab-pane fade show active" id="general_detail">
                    <div class="row">
                        <div class="col-lg-12 col-xl-9 mx-auto">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mt-0 mb-3">Enrolled Course</h4>
                                    <div class="table-responsive">
                                        <table id="datatable" class="table table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>SL No.</th>
                                                    <th>Course</th>
                                                    <th>Teacher</th>
                                                    <th>Time</th>
                                                    <th>Section</th>
                                                    <th>course Outline</th>
                                                    <th>Semester</th>
                                                    <th>Attendance</th>
                                                    <th>Teaching Evaluation</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($enrolls as $key=>$data)
                                                <tr>
                                                    <td>{{++$key}}</td>
                                                    <td>{{$data->offer->course->c_no ?? ''}}</td>
                                                    <td>{{$data->offer->teacher->user->name}}</td>
                                                    <td>{{$data->offer->o_day}} {{$data->offer->o_time}}</td>
                                                    <td>{{$data->offer->section}}</td>
                                                    <td>
                                                        @if($data->offer->course_outline != NULL)
                                                        <a href="{{url('/course_outline',$data->offer->course_outline)}}"
                                                            class="btn btn-gradient-primary"
                                                            target="_blank">Download</a>
                                                        @else
                                                        Not Uploaded
                                                        @endif
                                                    </td>

                                                    <td>{{$data->offer->semester->sem_name}}
                                                        {{$data->offer->semester->sem_year}}</td>
                                                    <td>
                                                        <a href="{{route('view.attendance',[$data->offer->id, $data->id])}}"
                                                            class="btn btn-gradient-primary">View</a>
                                                    </td>
                                                    <td>

                                                        @if($data->offer->semester->is_enable_teaching_evaluation == 0)
                                                        <span class="badge badge-danger">Not Enable</span>
                                                        @else
                                                        @if($data->teaching_evaluation)
                                                        Submitted
                                                        @else
                                                        <a href="{{route('teaching.evaluation',$data->id)}}"
                                                            class="btn btn-gradient-danger">Not
                                                            Submitted</a>
                                                        @endif
                                                        @endif

                                                    </td>
                                                    <td>{{$data->en_status}}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!--end card-body-->
                            </div>
                            <!--end card-->
                        </div>
                    </div>
                    <!--end row-->
                </div>
                <!--end general detail-->

                <div class="tab-pane fade" id="activity_detail">
                    <div class="row">
                        <div class="col-lg-12 col-xl-9 mx-auto">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mt-0 mb-3">Payment</h4>
                                    <table id="datatable" class="table table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>SL No.</th>
                                                <th>Items</th>
                                                <th>Description</th>
                                                <th>Amount</th>
                                                <th>Paid</th>
                                                <th>Due</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($transactions as $key=>$data)
                                            <tr>
                                                <td>{{++$key}}</td>
                                                <td>{{$data->fee->f_title}}</td>
                                                <td>{{$data->tr_description}}</td>
                                                <td>{{$data->tr_payble}}</td>
                                                <td>
                                                    <?php 
                                                $have_paid = App\Models\Payment::where('tr_id',$data->id)->select(DB::raw("SUM(pay_amount)
                                                as paid"))->first();
                                                //dd($test);
                                                ?>
                                                    {{$have_paid->paid}}
                                                </td>
                                                <td>{{$data->tr_payble - $have_paid->paid}}</td>
                                                <td>{{$data->tr_status}}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <!--end card-body-->
                            </div>
                            <!--end card-->

                        </div>
                        <!--end col-->


                    </div>
                    <!--end row-->
                </div>
                <!--end education detail-->


                <!--end portfolio detail-->

                <div class="tab-pane fade" id="settings_detail">
                    <div class="row">
                        <div class="col-lg-12 col-xl-9 mx-auto">
                            <div class="card">
                                <div class="card-body">
                                    <form method="post" class="card-box" action="{{route('profile.update')}}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="c_no">Mobile No</label>
                                                    <input type="text" name="st_mobile" class="form-control"
                                                        value="{{$student->st_mobile}}">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="c_title">Profile Picture</label>
                                                    <input type="file" name="picture" id="input-file-now-custom-1" />
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit"
                                            class="btn btn-gradient-primary btn-sm px-4 mt-3 float-right mb-0">Update
                                            Profile</button>
                                    </form>


                                </div>
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                </div>
                <!--end settings detail-->
            </div>
            <!--end tab-content-->

        </div>
        <!--end col-->
    </div>

</div>
@stop

@section('footerScript')
<script src="{{ URL::asset('plugins/jvectormap/jquery-jvectormap-2.0.2.min.js') }}"></script>
<script src="{{ URL::asset('plugins/jvectormap/jquery-jvectormap-us-aea-en.js') }}"></script>
<script src="{{ URL::asset('assets/pages/jquery.analytics_dashboard.init.js') }}"></script>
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