@extends('layouts.master')

@section('title', 'Student Lists')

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
                                 @slot('title') Student Lists @endslot
                                 @slot('item1') SMS @endslot
                                 @slot('item2') Student Lists @endslot
                                 @endcomponent

                        </div><!--end col-->
                    </div>
                    <!-- end page title end breadcrumb -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
    
                                    <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                        <tr>
                                            <th>Roll</th>
                                            <th>Name</th>
                                            <th>Mobile</th>
                                            <th>Semester</th>
                                        </tr>
                                        </thead>
    
    
                                        <tbody>
                                        @foreach($students as $data)
                                        <tr>
                                            <td>{{$data->st_roll}}</td>
                                            <td>{{$data->user->name}}</td>
                                            <td>{{$data->mobile}}</td>
                                            <td>{{$data->semester->sem_name}}</td>
                                        </tr>
                                        @endforeach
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