@extends('layouts.master')

@section('title', 'Update Student')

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
                    <h4 class="mt-0 header-title">Update Student</h4>
                    <form class="" action="{{route('student.edit', $student->id)}}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_roll">Class Roll</label>
                                    <input type="text" name="st_roll" class="form-control" id="st_roll"
                                        value="{{$student->st_roll}}" readonly="1">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_roll">Registration No</label>
                                    <input type="text" name="reg_no" class="form-control" id="reg_no"
                                        value="{{$student->reg_no}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">Student Name</label>
                                    <input type="text" name="name" class="form-control" id="name"
                                        value="{{$student->user->name}}" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Gender</label>
                                    <select class="select2 form-control mb-3 custom-select" name="st_gender">
                                        <option value="{{$student->st_gender}}">{{$student->st_gender}}</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" class="form-control" id="email"
                                        value="{{$student->user->email}}" readonly="1">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="father_name">Father's Name</label>
                                    <input type="text" name="father_name" class="form-control" id="father_name"
                                        value="{{$student->father_name ?? ''}}" required="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mother_name">Mother's Name</label>
                                    <input type="text" name="mother_name" class="form-control" id="mother_name"
                                        value="{{$student->mother_name ?? ''}}" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_mobile">Mobile</label>
                                    <input type="text" name="st_mobile" class="form-control" id="st_mobile"
                                        value="{{$student->st_mobile}}" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Admitted Session</label>
                                    <select class="select2 form-control mb-3 custom-select" name="sem_id">
                                        <option value="{{$student->sem_id}}">{{$student->semester->sem_name}}
                                            {{$student->semester->sem_year}}
                                        </option>
                                        @foreach($semesters as $value)
                                        <option value="{{$value->id}}">{{$value->sem_name}} {{$value->sem_year}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_status">Hall</label>
                                    <select class="select2 form-control mb-3 custom-select" name="hall_id">
                                        <option value="{{$student->hall_id}}">
                                            {{$student->hall_id != NULL ? $student->hall->name : ''}}</option>
                                        @foreach($halls as $hall)
                                        <option value="{{$hall->id}}">{{$hall->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_status">Status</label>
                                    <select class="select2 form-control mb-3 custom-select" name="st_status">
                                        <option value="{{$student->st_status}}">{{$student->st_status}}</option>
                                        <option value="Current">Current</option>
                                        <option value="Completed">Completed</option>
                                        <option value="Incompleted">Incompleted</option>
                                        <option value="In-Active">n-Active</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_mobile">Upload Profile Picture</label>
                                    <input type="file" name="picture" class="form-control" id="picture">
                                    <img src="{{url('/profile_picture',$student->user->picture)}}"
                                        style="height: 128px; width: 128px;" alt="" class="img-thumbnail">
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