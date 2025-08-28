@extends('layouts.master')

@section('title', 'New Semester')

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
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Add New Semester</h4>
                    <form class="" action="{{route('store.semester')}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_no">Semester Name</label>
                                    <input type="text" name="sem_name" class="form-control" id="sem_name" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_title">Semester Year</label>
                                    <input type="text" name="sem_year" class="form-control" id="sem_year" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_title">Batch</label>
                                    <input type="text" name="batch" class="form-control" id="batch" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_title">Semester Start</label>
                                    <input type="date" name="sem_start" class="form-control" id="sem_start" required="">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_title">Semester End</label>
                                    <input type="date" name="sem_end" class="form-control" id="sem_end" required="">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_status">Status</label>
                                    <select class="select2 form-control mb-3 custom-select" name="sem_status">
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

        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Year</th>
                                    <th>Batch</th>
                                    <th>Start</th>
                                    <th>End</th>
                                    <th>Teaching Evaluation</th>
                                    <th>Status</th>
                                    <th>Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($semesters as $value)
                                <tr>
                                    <td>{{$value->sem_name}}</td>
                                    <td>{{$value->sem_year}}</td>
                                    <td>{{$value->batch}}</td>
                                    <td>{{$value->sem_start}}</td>
                                    <td>{{$value->sem_end}}</td>
                                    <td>
                                        {{$value->is_enable_teaching_evaluation == 1 ? 'Enable' : 'Disable'}}
                                    </td>
                                    <td>{{$value->sem_status}}</td>
                                    <td><a href="{{route('edit.semester',$value->id)}}"><i
                                                data-feather="edit-3"></a></i></td>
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