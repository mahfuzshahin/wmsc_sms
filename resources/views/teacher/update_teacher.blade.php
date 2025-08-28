@extends('layouts.master')

@section('title', 'Update')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            @component('common-components.breadcrumb')
            @slot('title') Teacher @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Application @endslot
            @endcomponent
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Update Teacher</h4>
                    <form class="" action="{{route('edit.teacher', $id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name">Faculty Name</label>
                                    <input type="text" name="name" class="form-control" id="name"
                                        value="{{$teacher->user->name}}" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="gender">Gender</label>
                                    <select class="select2 form-control mb-3 custom-select" name="gender">
                                        <option value="{{$teacher->gender}}">{{$teacher->gender}}</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_mobile">Mobile</label>
                                    <input type="text" name="mobile" class="form-control" value="{{$teacher->mobile}}"
                                        required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{$teacher->user->email}}" id="email" readonly="1">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="initial">Teacher Initial</label>
                                    <input type="text" name="initial" class="form-control" value="{{$teacher->initial}}"
                                        id="initial" required="">
                                </div>
                            </div>


                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="desig">Desgination</label>
                                    <select class="select2 form-control mb-3 custom-select" name="desig">
                                        <option value="{{$teacher->desig}}">{{$teacher->designation->title}}</option>
                                        @foreach($designations as $value)

                                        <option value="{{$value->id}}">{{$value->title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_status">Status</label>
                                    <select class="select2 form-control mb-3 custom-select" name="status">
                                        <option value="{{$teacher->status}}">{{$teacher->status}}</option>
                                        <option value="Active">Active</option>
                                        <option value="On-Leave">On-Leave</option>
                                        <option value="Retired">Retired</option>

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="st_mobile">Upload Profile Picture</label>
                                    <input type="file" name="picture" class="form-control" id="picture">
                                    <img src="{{url('/profile_picture/',$teacher->user->picture)}}"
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