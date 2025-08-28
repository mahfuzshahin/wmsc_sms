@extends('layouts.master')

@section('title', 'New Fees')

@section('content')
   <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                @component('common-components.breadcrumb')
                    @slot('title') Fees @endslot
                    @slot('item1') SMS @endslot
                    @slot('item2') Application @endslot
                @endcomponent
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="mt-0 header-title">Add New Fees</h4>
                        <form class="" action="{{route('store.fees')}}" method="post">
                        @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="f_title">Source of Fees</label>
                                        <input type="text" name="f_title" class="form-control" id="f_title" required="">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="f_amount">Amount</label>
                                        <input type="number" name="f_amount" class="form-control" id="f_amount" required="">
                                    </div>
                                </div>
                            
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="f_paytime">When to Pay</label>
                                        <select class="select2 form-control mb-3 custom-select" name="f_paytime">
                                            <option value="One time at Admission">One time at Admission</option>
                                            <option value="One time Middle">One time Middle</option>
                                            <option value="Each Semester">Each Semester</option>
                                            <option value="Per Course">Per Course</option>
                                            <option value="Per Credit"></option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="f_status">Status</label>
                                        <select class="select2 form-control mb-3 custom-select" name="f_status">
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
                        <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                            <tr>
                                <th>Titile</th>
                                <th>Amount</th>
                                <th>Pay Time</th>
                                <th>Edit</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach($fees as $value)
                                <tr>
                                    <td>{{$value->f_title}}</td>
                                    <td>{{$value->f_amount}}</td>
                                    <td>{{$value->f_paytime}}</td>
                                    <td><a href="{{route('edit.fees',$value->id)}}"><i data-feather="edit-3"></a></i></td>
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