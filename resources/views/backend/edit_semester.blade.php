@extends('layouts.master')

@section('title', 'Update Semester')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            @component('common-components.breadcrumb')
            @slot('title') Semester @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Application @endslot
            @endcomponent
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Update Semester</h4>
                    <form class="" action="{{route('update.semester', $id)}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_no">Semester Name</label>
                                    <input type="text" name="sem_name" class="form-control" id="sem_name"
                                        value="{{$semesters->sem_name}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_title">Semester Year</label>
                                    <input type="text" name="sem_year" class="form-control" id="sem_year"
                                        value="{{$semesters->sem_year}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_title">Batch</label>
                                    <input type="text" name="batch" class="form-control" id="batch"
                                        value="{{$semesters->batch}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_title">Semester Start</label>
                                    <input type="date" name="sem_start" class="form-control" id="sem_start"
                                        value="{{$semesters->sem_start}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_title">Semester End</label>
                                    <input type="date" name="sem_end" class="form-control" id="sem_end"
                                        value="{{$semesters->sem_end}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="is_enable_teaching_evaluation">Teaching Evaluation</label>
                                    <select class="select2 form-control mb-3 custom-select"
                                        name="is_enable_teaching_evaluation">
                                        <option value="{{$semesters->is_enable_teaching_evaluation}}">
                                            {{$semesters->is_enable_teaching_evaluation == 1 ? 'Enable' : 'Disable'}}
                                        </option>
                                        <option value="0">Disable</option>
                                        <option value="1">Enable</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_status">Status</label>
                                    <select class="select2 form-control mb-3 custom-select" name="sem_status">
                                        <option value="{{$semesters->sem_status}}">{{$semesters->sem_status}}</option>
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