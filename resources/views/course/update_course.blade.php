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
                    <h4 class="mt-0 header-title">Update</h4>
                    <form class="" action="{{route('edit.course', $id)}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_no">Course Code</label>
                                    <input type="text" name="c_no" class="form-control" id="c_no" required=""
                                        value="{{$course->c_no}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_title">Course Title</label>
                                    <input type="text" name="c_title" class="form-control" id="c_title"
                                        value="{{$course->c_title}}" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_credit">Credit Hours</label>
                                    <input type="text" name="c_credit" class="form-control" id="c_credit"
                                        value="{{$course->c_credit}}" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_desc">Description (Max 1000 Character)</label>
                                    <textarea type="text" name="c_desc" class="form-control" id="c_desc"
                                        required="">{{$course->c_desc}}</textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="syl_id">Syllabus</label>
                                    <select class="select2 form-control mb-3 custom-select" name="syl_id">
                                        <option value="{{$course->syl_id}}">{{$course->syllabus->syl_name}}</option>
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
                                        @if(!$p1)
                                        <option value="0">Select</option>
                                        @else
                                        <option value="{{$p1->pre_c_id}}">{{$p1->course->c_title}}
                                        </option>

                                        @endif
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
                                        @if(!$p2)
                                        <option value="0">Select</option>
                                        @else
                                        <option value="{{$p2->pre_c_id}}">{{$p2->course->c_title}}
                                        </option>
                                        @endif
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