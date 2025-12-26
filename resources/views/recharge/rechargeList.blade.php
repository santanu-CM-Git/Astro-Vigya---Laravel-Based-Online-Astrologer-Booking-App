@extends('adminLayout.adminHeader')
@section('admin-page')

<?php
$baseurl =  url('/');

?>


<div class="breadcrumbs">
    <div class="breadcrumbs-inner">
        <div class="row m-0">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Dashboard</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="#">Dashboard</a></li>
                            <li><a href="#">Recharge</a></li>
                            <li class="active">Recharge List</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div> <br>
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-five">
                        <div class="stat-icon dib flat-color-1">
                            <i class="pe-7s-cash"></i>
                        </div>
                        <div class="stat-content">
                            <div class="text-left dib">
                                <div class="stat-text">₹<span class="count">{{$recharge_amount}}</span></div>
                                <div class="stat-heading">Total Recharge</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-one">
                        <div class="stat-icon dib"><i class="pe-7s-cash text-success border-success"></i></div>
                        <div class="stat-content dib">
                            <div class="stat-text"> Complete Recharge</div>
                            <div class="stat-digit">{{$total_complete_recharge}}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-one">
                        <div class="stat-icon dib"><i class="pe-7s-cash text-danger border-danger"></i></div>
                        <div class="stat-content dib">
                            <div class="stat-text"> Incomplete Recharge</div>
                            <div class="stat-digit">{{$total_incomplete_recharge}}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="content">
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Recharge List</strong>&nbsp;&nbsp;
                        <button  class="btn btn-success" onclick="downloadTableAsExcel()"><i class="fa-solid fa-file-excel"></i> Download as Excel</button> &nbsp; &nbsp;
                        {{-- <button class="btn btn-secondary" onclick="downloadTableAsPDF()"><i class="fa-solid fa-file-pdf"></i> Download as PDF</button> --}}
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th>User Name</th>
                                    <th> Price (₹)</th>
                                    <th> GST (18%)</th>
                                    <th> Total Amount (₹)</th>
                                    <th>Recharge Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($recharge_count > 0)
                                @foreach($recharge_details as $key => $recharge)
                                <tr>
                                    <td class="serial">{{$key+1}}</td>
                                    <td>
                                        @if(!empty($recharge->userName->full_name))
                                        {{$recharge->userName->full_name}}
                                        @else
                                        N/A
                                        @endif
                                    </td>
                                    <td> {{$recharge->package_price ?? $recharge->customer_amount}} </td>
                                    <td> {{$recharge->gst_price}} </td>
                                    <td> {{$recharge->purchase_price}} </td>

                                    @php
                                    $date = DateTime::createFromFormat('Y-m-d H:i:s', $recharge->created_at);
                                    $booking_date = $date->format('d F Y');

                                    $time = DateTime::createFromFormat('Y-m-d H:i:s', $recharge->created_at);
                                    $booking_time = $time->format('h:i A');

                                    @endphp
                                    <td> {{$booking_date.' ('.$booking_time.')'}}</td>
                                    <td>
                                        @if($recharge->status === '1')
                                        <button type="button" class="badge badge-success"><i class="fa-solid fa-thumbs-up"></i> Complete</button>
                                        @else
                                        <button type="button" class="badge badge-danger"><i class="fa-solid fa-xmark"></i> Incomplete</button>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


        </div>
    </div><!-- .animated -->
</div><!-- .content -->

<!-- Scripts -->
<script type="text/javascript">
    function confirmDelete() {
        return confirm('Are you sure you want to delete this course ?');
    }
</script>



<script src="{{asset('assets/js/lib/data-table/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/dataTables.bootstrap.min.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/buttons.bootstrap.min.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/jszip.min.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/vfs_fonts.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/buttons.html5.min.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/buttons.print.min.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/buttons.colVis.min.js')}}"></script>
<script src="{{asset('assets/js/init/datatables-init.js')}}"></script>
<link rel="stylesheet" href="{{asset('assets/css/lib/datatable/dataTables.bootstrap.min.css')}}">

<script type="text/javascript">
    $(document).ready(function() {
        $('#bootstrap-data-table-export').DataTable();
    });
</script>

@endsection