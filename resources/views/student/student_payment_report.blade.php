@extends('layouts.master')

@section('title', 'Student Payment Report')
@section('headerStyle')
<!-- DataTables -->
<link href="{{ URL::asset('plugins/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{ URL::asset('plugins/datatables/buttons.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
<!-- Responsive datatable examples -->
<link href="{{ URL::asset('plugins/datatables/responsive.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
@stop
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">

            @component('common-components.breadcrumb')
            @slot('title') Payment Report for Batch @endslot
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
                    <form class="" action="{{route('payment.student')}}" method="get">

                        <div class="row">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="username">Batch</label>
                                    <select class="select2 form-control mb-3 custom-select" name="sem_id">
                                        @foreach($semesters as $value)
                                        <option value="{{$value->id}}">Batch-{{$value->batch}}</option>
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

        </div> <!-- end col -->
    </div> <!-- end row -->
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-body">
                    <a class="btn btn-gradient-primary px-5 py-2"
                        href="{{route('payment.student.pdf')}}?sem_id={{$data->first()->student->sem_id}}">Download
                        Payment Report</a>
                    <table id="datatable" class="table table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th>Roll</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>Payble</th>
                                <th>Paid</th>
                                <th>Due</th>
                            </tr>
                        </thead>
                        @forelse($data as $value)
                        <tr>
                            <td>{{$value->student->st_roll}}</td>
                            <td>{{$value->student->user->name}}</td>
                            <td>{{$value->student->st_mobile}}</td>
                            <td>{{$value->payble}}</td>
                            <td>
                                <?php 
                                $have_paid = App\Models\Payment::join('transactions', 'payments.tr_id', '=', 'transactions.id')
                                            ->where('transactions.st_id',$value->st_id)
                                            ->select(DB::raw("SUM(payments.pay_amount) as paid"))
                                            ->first();
                                ?>
                                {{$have_paid->paid}}
                            </td>
                            <td>{{$value->payble - $have_paid->paid}}</td>
                        </tr>
                        @empty
                        @endforelse
                        <tbody>

                        </tbody>
                    </table>

                </div>
            </div>
        </div> <!-- end col -->
    </div> <!-- end row -->

</div><!-- container -->
@stop
@section('footerScript')
<!-- Required datatable js -->
<script src="{{ URL::asset('plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/dataTables.bootstrap4.min.js')}}"></script>
<!-- Buttons examples -->
<script src="{{ URL::asset('plugins/datatables/dataTables.buttons.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/buttons.bootstrap4.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/jszip.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/pdfmake.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/vfs_fonts.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/buttons.html5.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/buttons.print.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/buttons.colVis.min.js')}}"></script>
<!-- Responsive examples -->
<script src="{{ URL::asset('plugins/datatables/dataTables.responsive.min.js')}}"></script>
<script src="{{ URL::asset('plugins/datatables/responsive.bootstrap4.min.js')}}"></script>
<script src="{{ URL::asset('assets/pages/jquery.datatable.init.js')}}"></script>
@stop