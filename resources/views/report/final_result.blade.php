@extends('layouts.master')

@section('title', 'Final Student Result')

@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">

            @component('common-components.breadcrumb')
            @slot('title') Semester Report @endslot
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
                    <h4 class="mt-0 header-title">Final Student Result</h4>
                    <form class="" action="{{route('final.result.pdf')}}" method="get">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Completed Semester</label>
                                    <select class="select2 form-control mb-3 custom-select" name="completed_semester">
                                        <option>Select</option>
                                        @foreach($semesters as $value)
                                        <option value="{{$value->id}}">
                                            {{$value->sem_name}}-{{$value->sem_year}}</option>
                                        @endforeach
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
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Final Student Result With Payment</h4>
                    <form class="" action="{{route('final.result.payment.pdf')}}" method="get">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Completed Semester</label>
                                    <select class="select2 form-control mb-3 custom-select" name="completed_semester">
                                        <option>Select</option>
                                        @foreach($semesters as $value)
                                        <option value="{{$value->id}}">
                                            {{$value->sem_name}}-{{$value->sem_year}}</option>
                                        @endforeach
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
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Final Student Result With Due</h4>
                    <form class="" action="{{route('final.result.due.pdf')}}" method="get">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Completed Semester</label>
                                    <select class="select2 form-control mb-3 custom-select" name="completed_semester">
                                        <option>Select</option>
                                        @foreach($semesters as $value)
                                        <option value="{{$value->id}}">
                                            {{$value->sem_name}}-{{$value->sem_year}}</option>
                                        @endforeach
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
        </div>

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