@extends('layouts.master')

@section('title', 'Teaching Evaluation Report')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            @component('common-components.breadcrumb')
            @slot('title') Teaching Evaluation Report @endslot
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
                    <h4 class="mt-0 header-title">Teaching Evaluation Report</h4>
                    <form class="" action="{{route('teaching.evaluation.report.pdf')}}" method="get">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Semester</label>
                                    <select class="select2 form-control mb-3 custom-select" name="sem_id" id="sem_id">
                                        <option>Select</option>
                                        @foreach($semesters as $value)
                                        <option value="{{$value->sem_id}}">{{$value->semester->sem_name}}
                                            {{$value->semester->sem_year}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username"> Course</label>
                                    <select class="select2 form-control mb-3 custom-select" name="offer_id"
                                        id="offer_id">
                                        <option value="">Select Course</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12 text-right">
                                <button type="submit" class="btn btn-gradient-primary px-5 py-2">Search</button>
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
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script> -->
<script type="text/javascript">
$("#sem_id").change(function() {
    console.log("/teaching/evaluation/getcourse/" + $(this).val())
    $.ajax({
        url: "/teaching/evaluation/getcourse/" + $(this).val(),
        method: 'GET',
        success: function(data) {
            $('#offer_id').html(data.html);
        }
    });
});
</script>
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