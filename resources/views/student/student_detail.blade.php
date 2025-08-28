@extends('layouts.master')

@section('title', 'Student Details')

@section('headerStyle')
<link href="{{ URL::asset('plugins/dropify/css/dropify.min.css')}}" rel="stylesheet">
<link href="{{ URL::asset('plugins/filter/magnific-popup.css')}}" rel="stylesheet" type="text/css" />
<link href="{{ URL::asset('plugins/lightpick/lightpick.css')}}" rel="stylesheet" />

@stop

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">

            @component('common-components.breadcrumb')
            @slot('title') Profile @endslot
            @slot('item1') Application @endslot
            @slot('item2') SMS @endslot
            @endcomponent

        </div>
        <!--end col-->
    </div>
    <!-- end page title end breadcrumb -->
    <div class="row">
        <div class="col-12">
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
                                            class="dripicons-dots-3 text-info font-18 mt-2 mr-2"></i> <b>Department</b>
                                        : PMASDS</li>
                                    <li class="mt-2 text-dark">
                                        <form action="{{route('reset.password', $student->id)}}" method="post">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="password" value="{{$student->st_roll}}">
                                            <button type="submit" class="btn btn-primary">Reset Password</button>
                                        </form>
                                    </li>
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
                            <a class="nav-link" id="portfolio_detail_tab" data-toggle="pill"
                                href="#portfolio_detail">Result</a>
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
        <div class="col-12">
            <div class="tab-content detail-list" id="pills-tabContent">
                <div class="tab-pane fade show active" id="general_detail">
                    <div class="row">
                        <div class="col-lg-12 col-xl-9 mx-auto">


                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mt-0 mb-3">Enrolled Course</h4>
                                    <table id="datatable" class="table table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>SL No.</th>
                                                <th>Course</th>
                                                <th>Title</th>
                                                <th>Teacher</th>
                                                <th>Section</th>
                                                <th>Time</th>
                                                <th>Semester</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($enrolls as $key=>$data)
                                            <tr>
                                                <td>{{++$key}}</td>
                                                <td>{{$data->offer->course->c_no}}</td>
                                                <td>{{$data->offer->course->c_title}}</td>
                                                <td>{{$data->offer->teacher->user->name}}</td>
                                                <td>{{$data->offer->section}}</td>
                                                <td>{{$data->offer->o_day}} {{$data->offer->o_time}}</td>
                                                <td>{{$data->offer->semester->sem_name}}
                                                    {{$data->offer->semester->sem_year}}</td>
                                                <td>{{$data->en_status}}</td>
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
                                                ?>
                                                    {{$have_paid->paid}}
                                                </td>
                                                <td>
                                                    {{$data->tr_payble - $have_paid->paid}}
                                                </td>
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

                <div class="tab-pane fade" id="portfolio_detail">
                    <div class="row">
                        <div class="col-lg-12 col-xl-9 mx-auto">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mt-0 mb-3">Enrolled Course</h4>
                                    <table id="datatable" class="table table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>SL No.</th>
                                                <th>Course</th>
                                                <th>Title</th>
                                                <th>Teacher</th>
                                                <th>Semester</th>
                                                <th>Grade Point</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($enrolls as $key=>$data)
                                            <tr>
                                                <td>{{++$key}}</td>
                                                <td>{{$data->offer->course->c_no}}</td>
                                                <td>{{$data->offer->course->c_title}}</td>
                                                <td>{{$data->offer->teacher->user->name}}</td>
                                                <td>{{$data->offer->semester->sem_name}}
                                                    {{$data->offer->semester->sem_year}}</td>
                                                <td>{{$data->grade_point}}</td>
                                                <td>{{$data->en_status}}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <!--end card-body-->
                            </div>
                            <!--end card-->
                        </div>
                    </div>
                    <!--end row-->
                </div>
                <!--end portfolio detail-->

                <div class="tab-pane fade" id="settings_detail">
                    <div class="row">
                        <div class="col-lg-12 col-xl-9 mx-auto">
                            <div class="card">
                                <div class="card-body">
                                    <form method="post" class="card-box">
                                        <input type="file" id="input-file-now-custom-1" class="dropify"
                                            data-default-file="{{url('/profile_picture/',$student->user->picture)}}" />


                                    </form>

                                    <div class="">
                                        <form class="form-horizontal form-material mb-0">
                                            <div class="form-group">
                                                <input type="text" placeholder="Full Name" class="form-control">
                                            </div>

                                            <div class="form-group row">
                                                <div class="col-md-4">
                                                    <input type="email" placeholder="Email" class="form-control"
                                                        name="example-email" id="example-email">
                                                </div>
                                                <div class="col-md-4">
                                                    <input type="password" placeholder="password" class="form-control">
                                                </div>
                                                <div class="col-md-4">
                                                    <input type="password" placeholder="Re-password"
                                                        class="form-control">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-md-6">
                                                    <input type="text" placeholder="Phone No" class="form-control">
                                                </div>
                                                <div class="col-md-6">
                                                    <select class="form-control">
                                                        <option>London</option>
                                                        <option>India</option>
                                                        <option>Usa</option>
                                                        <option>Canada</option>
                                                        <option>Thailand</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <textarea rows="5" placeholder="Message"
                                                    class="form-control"></textarea>
                                                <button
                                                    class="btn btn-gradient-primary btn-sm px-4 mt-3 float-right mb-0">Update
                                                    Profile</button>
                                            </div>
                                        </form>
                                    </div>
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
    <!--end row-->

</div><!-- container -->
@stop

@section('footerScript')
<script src="{{ URL::asset('plugins/dropify/js/dropify.min.js')}}"></script>
<script src="{{ URL::asset('plugins/moment/moment.js')}}"></script>
<script src="{{ URL::asset('plugins/filter/isotope.pkgd.min.js')}}"></script>
<script src="{{ URL::asset('plugins/filter/masonry.pkgd.min.js')}}"></script>
<script src="{{ URL::asset('plugins/filter/jquery.magnific-popup.min.js')}}"></script>
<script src="{{ URL::asset('plugins/chartjs/chart.min.js')}}"></script>
<script src="{{ URL::asset('plugins/chartjs/roundedBar.min.js')}}"></script>
<script src="{{ URL::asset('plugins/lightpick/lightpick.js')}}"></script>
<script src="{{ URL::asset('assets/pages/jquery.profile.init.js')}}"></script>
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