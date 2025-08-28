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
                    <h4 class="mt-0 header-title">Student Information</h4>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <tr>
                                <th>Roll</th>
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
                            <!-- <tr>
                                <th>Download</th>
                                <td>

                                    <a href="{{route('payment.ledger', $st_id)}}"
                                        class="btn btn-gradient-primary">Download
                                        Payment
                                        Ledger</a>
                                </td>

                            </tr> -->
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
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Admission </h4>
                    <div class="table-responsive">

                        <form action="{{route('store.admission.payment', $st_id)}}" method="post">
                            @csrf
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Items</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($admission as $value)
                                    <tr>
                                        <input type="hidden" name="st_id" value="{{$st_id}}" />
                                        <input type="hidden" name="tr_id" value="{{$value->id}}" />
                                        <input type="hidden" name="received_by" value="{{Auth::user()->id}}" />
                                        <td>{{$value->fee->f_title}}</td>
                                        <td>
                                            <input type="hidden" class="form-control" value="{{$value->tr_payble}}">
                                            {{$value->tr_payble}}
                                        </td>
                                        <td>{{$value->tr_status}}</td>
                                    </tr>

                                    @endforeach

                                </tbody>
                            </table>
                            @if($paid_amount->paid == $admission_pay->payble)
                            <span style="color: green;"> <b> Payment of
                                    {{ number_format($paid_amount->paid, 2) }}
                                    was made on
                                    {{ date('d F Y', strtotime($paid_amount->pay_date)) }}</b> </span>
                            @else
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="pay_date">Date</label>
                                        <input type="date" name="pay_date" class="form-control" id="pay_date"
                                            required="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="scroll_no">Scroll No.</label>
                                        <input type="text" name="scroll_no" class="form-control" id="scroll_no">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 text-right">
                                    <button type="submit" class="btn btn-gradient-primary px-5 py-2">Save</button>
                                </div>
                            </div>
                            @endif
                            <div class="row">
                                <div class="col-sm-12">
                                    <a class="btn btn-primary"
                                        href="{{route('admin.payment.voucher', $st_id)}}">Generate Voucher</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div> <!-- end col -->
        <!-- <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Semester Fees</h4>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Items</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Have Paid</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($semesters_fees as $data)
                                <tr>
                                    <td>{{$data->fee->f_title}}</td>
                                    <td>{{$data->tr_description}}</td>
                                    <td>{{$data->fee->f_amount}}</td>
                                    <td>{{$data->tr_status}}</td>
                                </tr>
                                @empty
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div> -->
    </div>
    <div class="row">

        @foreach($sem as $value)
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">{{$value->sem_name}} {{$value->sem_year}} </h4>
                    <div class="table-responsive">
                        <form action="{{route('store.semester.payment', $st_id)}}" method="post">
                            @csrf
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Items</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                $transactions = App\Models\Transaction::where('st_id', $st_id)
                                                ->where('sem_id', $value->id)
                                                ->whereNotIn('f_id', [1,2,3,4,5,6])
                                                ->orderBy('f_id')
                                                ->get();
                                $semester_transaction_id = App\Models\Transaction::where('st_id', $st_id)
                                                           ->where('sem_id', $value->id)
                                                           ->whereNotIn('f_id', [1,2,3,4,5,6])
                                                           ->select('id')
                                                           ->get();
                                $semester_paid_amount = App\Models\Payment::whereIn('tr_id', $semester_transaction_id)
                                                            ->select(DB::raw("SUM(pay_amount) as paid"), "pay_date")
                                                            ->first();

                                $semester_pay = App\Models\Transaction::where('st_id', $st_id)
                                                ->where('sem_id', $value->id)
                                                ->whereNotIn('f_id', [1,2,3,4,5,6])
                                                ->select(DB::raw("SUM(tr_payble) as payble"))
                                                ->first();
                                ?>
                                    @foreach($transactions as $value)
                                    <tr>
                                        <input type="hidden" name="tr_id" value="{{$value->id}}" />
                                        <input type="hidden" name="sem_id" value="{{$value->sem_id}}" />
                                        <input type="hidden" name="received_by" value="{{Auth::user()->id}}" />
                                        <td>{{$value->tr_description}}</td>
                                        <td>{{$value->tr_payble}}</td>
                                        <td>{{$value->tr_status}}</td>
                                    </tr>
                                    @endforeach

                                </tbody>
                            </table>
                            @if($semester_paid_amount->paid == $semester_pay->payble)
                            <span style="color: green;"> <b> Payment of
                                    {{ number_format($semester_paid_amount->paid, 2) }}
                                    was made on
                                    {{ date('d F Y', strtotime($semester_paid_amount->pay_date)) }}</b> </span>
                            @else
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="pay_date">Date</label>
                                        <input type="date" name="pay_date" class="form-control" id="pay_date"
                                            required="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="scroll_no">Scroll No.</label>
                                        <input type="text" name="scroll_no" class="form-control" id="scroll_no">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 text-right">
                                    <button type="submit" class="btn btn-gradient-primary px-5 py-2">Save</button>
                                </div>
                            </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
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