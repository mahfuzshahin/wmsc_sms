@extends('layouts.master')

@section('title', 'Date Wise Payment')

@section('headerStyle')
<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/css/bootstrap-datepicker.css" />

@stop
@section('content')
<div class="container-fluid">
    <!-- Page-Title -->
    <div class="row">
        <div class="col-sm-12">
            @component('common-components.breadcrumb')
            @slot('title') Date Wise Payment @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Date Wise Payment @endslot
            @endcomponent

        </div>
        <!--end col-->
    </div>
    <!-- end page title end breadcrumb -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-5"></div>
                        <div class="col-md-5">
                            <div class="input-group input-daterange">
                                <input type="text" name="from_date" id="from_date" readonly class="form-control" />
                                <div class="input-group-addon">to</div>
                                <input type="text" name="to_date" id="to_date" readonly class="form-control" />
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="button" name="filter" id="filter" class="btn btn-info btn-sm">Search</button>
                            <button type="button" name="refresh" id="refresh"
                                class="btn btn-warning btn-sm">Refresh</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Received By</th>
                                    <th>Amount</th>
                                    <th>Payment Mode</th>
                                    <th>Payment Date</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                        {{ csrf_field() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</div><!-- container -->

@stop

@section('footerScript')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/js/bootstrap-datepicker.js"></script>

<script>
$(document).ready(function() {

    var date = new Date();

    $('.input-daterange').datepicker({
        todayBtn: 'linked',
        format: 'yyyy-mm-dd',
        autoclose: true
    });

    var _token = $('input[name="_token"]').val();

    fetch_data();

    function fetch_data(from_date = '', to_date = '') {
        $.ajax({
            url: "{{ route('daterange.fetch_data') }}",
            method: "POST",
            data: {
                from_date: from_date,
                to_date: to_date,
                _token: _token
            },
            dataType: "json",
            success: function(data) {

                var output = '';
                $('#total_records').text(data.length);

                var total = 0;
                for (var count = 0; count < data.length; count++) {
                    //output += data[count].pay_amount
                    //console.log(data[count].paid)
                    output += '<tr>';
                    output += '<td>' + data[count].name + '</td>';
                    output += '<td>' + data[count].paid + '</td>';
                    output += '<td>' + data[count].pay_mode + '</td>';
                    output += '<td>' + data[count].pay_date + '</td></tr>';

                    total += data[count].pay_amount
                    console.log(total)
                    $('#total_amount').html(total);
                }
                $('tbody').html(output);
            }
        })
    }

    $('#filter').click(function() {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        if (from_date != '' && to_date != '') {
            fetch_data(from_date, to_date);
        } else {
            alert('Both Date is required');
        }
    });

    $('#refresh').click(function() {
        $('#from_date').val('');
        $('#to_date').val('');
        fetch_data();
    });


});
</script>
@stop