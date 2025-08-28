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
        <div class="col-12">
            <div class="card">
                <div class="card-body  met-pro-bg">
                    <div class="met-profile">
                        <div class="row">
                            <div class="col-lg-4 align-self-center mb-3 mb-lg-0">
                                <div class="met-profile-main">
                                    <div class="met-profile-main-pic">
                                        <img src="{{url('/profile_picture/',Auth::user()->picture)}}"
                                            style="height: 128px; width: 128px;" alt="" class="rounded-circle">

                                    </div>
                                    <div class="met-profile_user-detail">
                                        <h5 class="met-user-name text-dark">{{Auth::user()->name}}</h5>

                                    </div>
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-lg-4 ml-auto">
                                <ul class="list-unstyled personal-detail">

                                    <li class="mt-2 text-dark"><i
                                            class="dripicons-mail text-info font-18 mt-2 mr-2"></i> <b> Email </b> :
                                        {{Auth::user()->email}}</li>
                                    <li class="text-dark"><i class="dripicons-phone mr-2 text-info font-18"></i> <b>
                                            phone </b> : {{$student->st_mobile}}</li>

                                    <li class="mt-2 text-dark"><i
                                            class="dripicons-dots-3 text-info font-18 mt-2 mr-2"></i> <b>Department</b>
                                        : WMASDS</li>
                                    <li class="mt-2 text-dark"><i
                                            class="dripicons-dots-3 text-info font-18 mt-2 mr-2"></i> <b>Hall</b>
                                        :
                                        @if($student->hall_id)
                                        {{$student->hall->name}}
                                        @endif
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
                            <a class="nav-link active" id="settings_detail_tab" data-toggle="pill"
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
        <div class="col-12">
            <div class="tab-content detail-list" id="pills-tabContent">


                <div class="tab-pane fade show active" id="settings_detail">
                    <div class="row">
                        <div class="col-lg-12 col-xl-9 mx-auto">
                            <div class="card">
                                <div class="card-body">
                                    <form method="post" class="card-box" action="{{route('profile.update')}}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <input type="file" name="picture" id="input-file-now-custom-1" />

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