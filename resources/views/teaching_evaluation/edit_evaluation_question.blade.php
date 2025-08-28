@extends('layouts.master')

@section('title', 'Update Evaluation Question')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">

            @component('common-components.breadcrumb')
            @slot('title') Update Evaluation Question @endslot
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
                    <h4 class="mt-0 header-title">Update Evaluation Question</h4>
                    <form class="" action="{{route('update.evaluation.question', $id)}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="question">Semester</label>
                                    <input type="text" name="questsemester_idion" class="form-control" id="semester_id"
                                        value="{{$evaluation->semester->sem_name ?? ''}} {{$evaluation->semester->sem_year ?? ''}}"
                                        readonly="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="question">Question</label>
                                    <input type="text" name="question" class="form-control" id="question"
                                        value="{{$evaluation->question}}" required="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="select2 form-control mb-3 custom-select" name="status">
                                        <option value="{{$evaluation->status}}">
                                            {{$evaluation->status == 1 ? 'Active' : 'In-active' }}</option>
                                        <option value="1">Active</option>
                                        <option value="0">In-active</option>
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
                <!--end card-body-->
            </div>
            <!--end card-->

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