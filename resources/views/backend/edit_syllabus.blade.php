@extends('layouts.master')

@section('title', 'Update Syllabus')

@section('content')
   <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                @component('common-components.breadcrumb')
                    @slot('title') Syllabus @endslot
                    @slot('item1') SMS @endslot
                    @slot('item2') Application @endslot
                @endcomponent
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="mt-0 header-title">Update Syllabus</h4>
                        <form class="" action="" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_title">Syllabus</label>
                                    <input type="text" name="syl_name" class="form-control" id="syl_name" value="{{$syllabuses->syl_name}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_title">Syllabus Start</label>
                                    <input type="date" name="syl_start" class="form-control" id="syl_start" value="{{$syllabuses->syl_start}}">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_title">Syllabus End</label>
                                    <input type="date" name="syl_end" class="form-control" id="syl_end" value="{{$syllabuses->syl_end}}">
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="c_status">Status</label>
                                    <select class="select2 form-control mb-3 custom-select" name="syl_status">
                                        <option value="{{$syllabuses->syl_status}}">{{$syllabuses->syl_status}}</option>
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