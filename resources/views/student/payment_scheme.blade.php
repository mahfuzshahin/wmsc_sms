@extends('layouts.master')

@section('title', 'Student Payment Scheme')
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
            @slot('title') Payment Scheme @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Application @endslot
            @endcomponent
        </div>
        <!--end col-->
    </div>
    <div class="row">
        <div class="col-3">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Admission </h4>
                    <div class="table-responsive">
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
                                    <td>{{$value->fee->f_title}}</td>
                                    <td>
                                        {{$value->tr_payble}}
                                    </td>
                                    <td>{{$value->tr_status}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <a class="btn btn-primary float-right" href="{{route('payment.voucher')}}">Generate Voucher</a>
                </div>
            </div>
        </div> <!-- end col -->

        @foreach($sem as $value)
        <div class="col-3">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">{{$value->sem_name}} {{$value->sem_year}} </h4>
                    <div class="table-responsive">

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
                                $student = App\Models\Student::where('user_id', Auth::user()->id)->first();
                                //dd($student);
                                $transactions = App\Models\Transaction::where('st_id', $student->id)
                                                ->where('sem_id', $value->id)
                                                ->whereNotIn('f_id', [1,2,3,4,5,6])
                                                ->orderBy('f_id')
                                                ->get();
                                
                                $semester_transaction_id = App\Models\Transaction::where('st_id', $student->user_id)
                                                           ->where('sem_id', $value->id)
                                                           ->whereNotIn('f_id', [1,2,3,4,5,6])
                                                           ->select('id')
                                                           ->get();
                                $semester_paid_amount = App\Models\Payment::whereIn('tr_id', $semester_transaction_id)
                                                        ->select(DB::raw("SUM(pay_amount) as paid"))
                                                        ->first();
                                
                                $semester_pay = App\Models\Transaction::where('st_id', $student->user_id)
                                                ->where('sem_id', $value->id)
                                                ->whereNotIn('f_id', [1,2,3,4,5,6])
                                                ->select(DB::raw("SUM(tr_payble) as payble"))
                                                ->first();
                                //dd($transactions);
                                ?>
                                @foreach($transactions as $value)
                                <tr>
                                    <td>{{$value->tr_description}}</td>
                                    <td>{{$value->tr_payble}}</td>
                                    <td>{{$value->tr_status}}</td>
                                </tr>
                                @endforeach

                            </tbody>
                        </table>

                        <a class="btn btn-primary float-right"
                            href="{{route('semester.payment.voucher', $value->sem_id)}}">Generate Voucher</a>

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