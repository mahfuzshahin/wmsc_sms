@extends('layouts.master')

@section('title', 'New Course')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            @component('common-components.breadcrumb')
            @slot('title') Course @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Application @endslot
            @endcomponent
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Add New Course</h4>
                    <form class="" action="{{route('store.course')}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_no">Course Code</label>
                                    <input type="text" name="c_no" class="form-control" id="c_no" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_title">Course Title</label>
                                    <input type="text" name="c_title" class="form-control" id="c_title" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_credit">Credit Hours</label>
                                    <input type="text" name="c_credit" class="form-control" id="c_credit" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_desc">Description (Max 1000 Character)</label>
                                    <textarea type="text" name="c_desc" class="form-control" id="c_desc"
                                        required=""></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="syl_id">Syllabus</label>
                                    <select class="select2 form-control mb-3 custom-select" name="syl_id">
                                        @foreach($syllabuses as $value)
                                        <option value="{{$value->id}}">{{$value->syl_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="pre_c_id">Prerequisite 1</label>
                                    <select class="select2 form-control mb-3 custom-select" name="pre_c_id">
                                        <option value="0">Select</option>
                                        @foreach($courses as $value)
                                        <option value="{{$value->id}}">{{$value->c_title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="pre_c_id">Prerequisite 2</label>
                                    <select class="select2 form-control mb-3 custom-select" name="pre_c_id_2">
                                        <option value="0">Select</option>
                                        @foreach($courses as $value)
                                        <option value="{{$value->id}}">{{$value->c_title}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_status">Status</label>
                                    <select class="select2 form-control mb-3 custom-select" name="c_status">
                                        <option value="Current">Current</option>
                                        <option value="Previous">Previous</option>
                                    </select>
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
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">

                        <table id="datatable" class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>Course Code</th>
                                    <th>Course</th>
                                    <th>Syllabus</th>
                                    <th>Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($courses as $data)
                                <tr>
                                    <td>{{$data->c_no}}</td>
                                    <td>{{$data->c_title}}</td>
                                    <td>{{$data->syllabus->syl_name}}</td>
                                    <td><a class="btn btn-gradient-primary"
                                            href="{{route('update.course', $data->id)}}">Update</a></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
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