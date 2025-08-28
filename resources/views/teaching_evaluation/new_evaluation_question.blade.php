@extends('layouts.master')

@section('title', 'New Evaluation Question')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">

            @component('common-components.breadcrumb')
            @slot('title') Evaluation Question @endslot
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
                    <h4 class="mt-0 header-title">Add New Evaluation Question</h4>
                    <form class="" action="{{route('store.evaluation.question')}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="semester_id">Semester</label>
                                    <select class="select2 form-control mb-3 custom-select" name="semester_id">
                                        @foreach($semesters as $value)
                                        <option value="{{$value->id}}">{{$value->sem_name}} {{$value->sem_year}}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="question">Question</label>
                                    <input type="text" name="question" class="form-control" id="question" required="">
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

        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>SL </th>
                                    <th>Semester</th>
                                    <th>Question</th>
                                    <th>Status</th>
                                    <th>Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($evaluations as $data)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$data->semester->sem_name}}</td>
                                    <td>{{$data->question}}</td>
                                    <td>{{$data->status == 1 ? 'Active' : 'In-active'}}</td>
                                    <td><a href="{{route('edit.evaluation.question',$data->id)}}"><i
                                                data-feather="edit-3"></a></i>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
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