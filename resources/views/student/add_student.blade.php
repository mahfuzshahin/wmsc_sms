@extends('layouts.master')

@section('title', 'Add Student')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">

            @component('common-components.breadcrumb')
            @slot('title') Student @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Application @endslot
            @endcomponent

        </div>
        <!--end col-->
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Add New Student</h4>
                    <form class="" action="{{route('add.student')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_roll">Class Roll</label>
                                    <input type="text" name="st_roll" class="form-control" id="st_roll" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_roll">Registration No</label>
                                    <input type="text" name="reg_no" class="form-control" id="reg_no" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">Student Name</label>
                                    <input type="hidden" name="password" class="form-control" id="password"
                                        value="123456789">
                                    <input type="hidden" name="role_id" class="form-control" id="role_id" value="3">
                                    <input type="text" name="name" class="form-control" id="name" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Gender</label>
                                    <select class="select2 form-control mb-3 custom-select" name="st_gender">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" class="form-control" id="email" required="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="father_name">Father's Name</label>
                                    <input type="text" name="father_name" class="form-control" id="father_name"
                                        required="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mother_name">Mother's Name</label>
                                    <input type="text" name="mother_name" class="form-control" id="mother_name"
                                        required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_mobile">Mobile</label>
                                    <input type="text" name="st_mobile" class="form-control" id="st_mobile" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Admitted Session</label>
                                    <select class="select2 form-control mb-3 custom-select" name="sem_id">
                                        @foreach($semesters as $value)
                                        <option value="{{$value->id}}">{{$value->sem_name}} {{$value->sem_year}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="st_status">Hall</label>
                                    <select class="select2 form-control mb-3 custom-select" name="hall_id">
                                        @foreach($halls as $hall)
                                        <option value="{{$hall->id}}">{{$hall->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="st_status">Status</label>
                                    <select class="select2 form-control mb-3 custom-select" name="st_status">
                                        <option value="Current">Current</option>
                                        <option value="Completed">Completed</option>
                                        <option value="Incompleted">Incompleted</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_mobile">Upload Profile Picture</label>
                                    <input type="file" name="picture" class="form-control" id="picture" required="">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12 text-right">
                                <button type="submit" class="btn btn-gradient-primary px-5 py-2">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
                <!--end card-body-->
            </div>
            <!--end card-->

        </div> <!-- end col -->

        <div class="col-lg-6">

        </div> <!-- end col -->
    </div> <!-- end row -->

</div><!-- container -->
@stop
@section('footerScript')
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