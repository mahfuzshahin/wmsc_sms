@extends('layouts.master')

@section('title', 'Teaching Evaluation')
@section('headerStyle')
<style>
.radio-container {
    display: inline-flex;
    align-items: center;
    margin-right: 20px;
}

.radio-container input {
    margin-right: 10px;
    height: 18px;
    width: 18px;
    accent-color: #007bff;
    /* Adds color to the radio button */
}

.radio-container span {
    font-size: 14px;
    color: #333;
}
</style>

@stop
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">

            @component('common-components.breadcrumb')
            @slot('title') Teaching Evaluation @endslot
            @slot('item1') SMS @endslot
            @slot('item2') <a href="{{route('home')}}">Home</a> @endslot
            @endcomponent

        </div>
        <!--end col-->
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Teaching Evaluation</h4>
                    <form class="" action="{{route('store.teaching.evaluation', $id)}}" method="post">
                        @csrf
                        <div class="row">
                            @foreach ($evaluations as $index => $evaluation)
                            <div class="col-md-12 mb-4">
                                <div class="p-4 border rounded-lg shadow">
                                    <p class="font-weight-bold">{{$loop->iteration}}. {{ $evaluation->question }}</p>
                                    <div>
                                        @foreach ($rating_types as $ratingType)
                                        <label class="radio-container">
                                            <input type="radio" name="responses[{{ $index }}][rating]"
                                                value="{{ $ratingType->id }}" required>
                                            <span>{{ $ratingType->name }}</span>
                                        </label>
                                        @endforeach
                                    </div>
                                    <input type="hidden" name="responses[{{ $index }}][evaluation_id]"
                                        value="{{ $evaluation->id }}">
                                    <input type="hidden" name="responses[{{ $index }}][offer_id]"
                                        value="{{ $enroll->o_id }}">
                                    <input type="hidden" name="responses[{{ $index }}][st_roll]"
                                        value="{{ $enroll->st_roll }}">
                                </div>
                            </div>
                            @endforeach
                            <!-- <div class="col-md-12 mb-4">
                                <div class="p-4 border rounded-lg shadow">
                                    <p class="font-weight-bold">Comment</p>
                                    <textarea name="comment" class="form-control" id="comment" required=""></textarea>
                                </div>
                            </div> -->
                        </div>

                        <div class="row">
                            <div class="col-sm-12 text-right">
                                <button type="submit" class="btn btn-gradient-primary px-5 py-2">Submit</button>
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