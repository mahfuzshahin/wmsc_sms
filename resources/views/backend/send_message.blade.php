@extends('layouts.master')

@section('title', 'Send Message')

@section('headerStyle')
<!-- DataTables -->
<link href="{{ URL::asset('plugins/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{ URL::asset('plugins/datatables/buttons.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
<!-- Responsive datatable examples -->
<link href="{{ URL::asset('plugins/datatables/responsive.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            @component('common-components.breadcrumb')
            @slot('title') Send Message @endslot
            @slot('item1') SMS @endslot
            @slot('item2') Application @endslot
            @endcomponent
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">Send Message </h4>
                    <form action="{{route('store.send.message')}}" method="post">
                        @csrf
                        <table id="" class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" class="form-control" id="select_all_checkboxes" />
                                    </th>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Batch</th>

                                </tr>
                            </thead>

                            <tbody>
                                @foreach($data as $value)
                                <tr>

                                    <td>

                                        <input type="hidden" name="receiver_id[{{$value->id}}]"
                                            value="{{$value->user_id}}">
                                        <input type="hidden" name="sender_id[{{$value->id}}]"
                                            value="{{Auth::user()->id}}">
                                        <input type="hidden" name="receiver_email[{{$value->id}}]"
                                            value="{{$value->user->email}}">
                                        <input type="hidden" name="created_at[{{$value->id}}]"
                                            value="<?php echo now(); ?>">
                                        <input type="hidden" name="updated_at[{{$value->id}}]"
                                            value="<?php echo now(); ?>">
                                        <input id="johnstonMessage" type="checkbox" class="form-control delete_checkbox"
                                            name="st_id[{{$value->id}}]" value="{{$value->id}}" />

                                    </td>
                                    <td>{{$value->st_roll}}

                                    </td>

                                    <td>
                                        {{$value->user->name}}
                                    </td>
                                    <td>{{$value->st_mobile}}</td>
                                    <td>{{$value->semester->batch}}</td>

                                </tr>
                                @endforeach

                            </tbody>
                        </table>

                        <div id="multiple_deletionh">
                            <label>Email Subject</label>
                            <input type="text" name="message_subject" class="form-control">
                            <p></p>
                            <label>Body</label>
                            <textarea id="w3review" name="message_body" class="form-control" rows="4"
                                cols="50"></textarea>
                            <p></p>
                            <button id="multiple_deletion" type="submit" class="btn btn-gradient-primary px-5 py-2">Send
                                Message</button>
                        </div>
                    </form>


                </div>
            </div>
        </div>
    </div>

</div>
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

<!-- Checkbox -->
<script src="{{ URL::asset('assets/checkbox/selectallcheckboxes.js')}}"></script>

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