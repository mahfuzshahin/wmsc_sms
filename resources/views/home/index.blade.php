@extends('layouts.master')

@section('title', 'Dashboard')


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

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-3">
            <div class="card report-card">
                <div class="card-body">
                    <div class="row d-flex justify-content-center">
                        <div class="col-8">
                            <p class="text-dark font-weight-semibold font-14">Student</p>
                            <h3 class="my-3">{{$student_count}}</h3>
                        </div>
                        <div class="col-4 align-self-center">
                            <div class="report-main-icon bg-light-alt">
                                <i data-feather="book" class="align-self-center icon-dual-pink icon-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end card-body-->
            </div>
            <!--end card-->
        </div>
        <!--end col-->
        <div class="col-md-6 col-lg-3">
            <div class="card report-card">
                <div class="card-body">
                    <div class="row d-flex justify-content-center">
                        <div class="col-8">
                            <p class="text-dark font-weight-semibold font-14">Teacher</p>
                            <h3 class="my-3">{{$teacher_count}}</h3>

                        </div>
                        <div class="col-4 align-self-center">
                            <div class="report-main-icon bg-light-alt">
                                <i data-feather="clock" class="align-self-center icon-dual-secondary icon-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end card-body-->
            </div>
            <!--end card-->
        </div>
        <!--end col-->
        <div class="col-md-6 col-lg-3">
            <div class="card report-card">
                <div class="card-body">
                    <div class="row d-flex justify-content-center">
                        <div class="col-8">
                            <p class="text-dark font-weight-semibold font-14">Admin</p>
                            <h3 class="my-3">{{$admin_count}}</h3>
                        </div>
                        <div class="col-4 align-self-center">
                            <div class="report-main-icon bg-light-alt">
                                <i data-feather="pie-chart" class="align-self-center icon-dual-purple icon-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end card-body-->
            </div>
            <!--end card-->
        </div>
        <!--end col-->
        <div class="col-md-6 col-lg-3">
            <div class="card report-card">
                <div class="card-body">
                    <div class="row d-flex justify-content-center">
                        <div class="col-8">
                            <p class="text-dark font-weight-semibold font-14">Courses</p>
                            <h3 class="my-3">{{$course_count}}</h3>

                        </div>
                        <div class="col-4 align-self-center">
                            <div class="report-main-icon bg-light-alt">
                                <i data-feather="message-square"
                                    class="align-self-center icon-dual-warning icon-lg"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end card-body-->
            </div>
            <!--end card-->
        </div>
        <!--end col-->
    </div>
    <!--end row-->

</div>
@stop