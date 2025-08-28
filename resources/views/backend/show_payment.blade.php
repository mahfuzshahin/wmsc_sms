@extends('layouts.master')

@section('title', 'Student Payment')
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
            @slot('title') Payment @endslot
            @slot('item1') W-MPH @endslot
            @slot('item2') Application @endslot
            @endcomponent

        </div>
        <!--end col-->
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Student Information</h4>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">

                            <tr>
                                <th>Student ID</th>
                                <td>{{$transactions->first()->student->st_roll}}</td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td>{{$transactions->first()->student->user->name}}</td>
                            </tr>
                            <tr>
                                <th>Mobile</th>
                                <td>{{$transactions->first()->student->st_mobile}}</td>
                            </tr>
                            <tr>
                                <th>E-mail</th>
                                <td>{{$transactions->first()->student->user->email}}</td>
                            </tr>
                            <tr>
                                <th>Batch</th>
                                <td>{{$transactions->first()->student->semester->batch}}
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>{{$transactions->first()->student->st_status}}</td>
                            </tr>
                            <tr>
                                <th>Download</th>
                                <td>

                                    <a href="{{route('payment.ledger', $st_id)}}"
                                        class="btn btn-gradient-primary">Download
                                        Payment
                                        Ledger</a>
                                </td>

                            </tr>
                        </table>
                        <!--end /table-->
                    </div>
                    <!--end /tableresponsive-->
                </div>
                <!--end card-body-->
            </div>
            <!--end card-->
        </div> <!-- end col -->
        <div class="col-lg-6">

            <!--end card-->
        </div> <!-- end col -->
    </div> <!-- end row -->


    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Semester</th>
                                    <th>Items</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Have Paid</th>
                                    <th>Due</th>
                                    <th>Status</th>
                                    <th>Pay</th>
                                    <th>Date</th>
                                    <th>Scroll No</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $value)
                                <form action="{{route('store.payment', $st_id)}}" method="post">
                                    @csrf
                                    <tr>
                                        <td>{{$value->semester->sem_name .' '.$value->semester->sem_year}}</td>
                                        <td>{{$value->fee->f_title}}</td>
                                        <td>{{$value->tr_description ?? $value->fee->f_paytime}}</td>
                                        <td>{{$value->tr_payble}}</td>
                                        <td>
                                            <?php 
                                                $have_paid = App\Models\Payment::where('tr_id',$value->id)->select(DB::raw("SUM(pay_amount)
                                                as paid"), "pay_date as date")->first();
                                                //dd($test);
                                                ?>
                                            {{$have_paid->paid}}
                                        </td>
                                        <td>{{$value->tr_payble - $have_paid->paid}}</td>
                                        <td>{{$value->tr_status}}</td>

                                        <td>
                                            <input type="text" class="form-control" name="pay_amount"
                                                value="{{$value->tr_payble}}" readonly>
                                            <input type="hidden" class="form-control" name="st_roll"
                                                value="{{$value->st_roll}}" readonly>
                                        </td>
                                        <td>
                                            @if($value->tr_payble - $have_paid->paid == 0)
                                            {{$have_paid->date}}
                                            @else
                                            <input type="date" class="form-control" name="pay_date" required>
                                            @endif
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="scroll_no">
                                        </td>
                                        <input type="hidden" name="tr_id" value="{{$value->id}}" />
                                        <input type="hidden" name="received_by" value="{{Auth::user()->id}}" />
                                        <td>
                                            @if($value->tr_payble - $have_paid->paid == 0)
                                            <p>Full Paid</p>
                                            @else
                                            <button type="submit" class="btn btn-gradient-primary">Save</button>
                                            @endif
                                        </td>
                                </form>
                                </tr>
                                @empty
                                @endforelse

                            </tbody>
                        </table>

                    </div>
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