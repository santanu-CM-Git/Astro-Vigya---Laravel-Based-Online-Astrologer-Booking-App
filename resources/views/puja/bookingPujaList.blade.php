@extends('adminLayout.adminHeader')
@section('admin-page')

<?php
$baseurl =  url('/');

?>



<div class="breadcrumbs">
   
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
                                <div class="stat-text">₹<span class="count">{{$total_purches_amount}}</span></div>
                                <div class="stat-heading">Total Booking Price</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-five">
                        <div class="stat-icon dib flat-color-2">
                            <i class="pe-7s-cart"></i>
                        </div>
                        <div class="stat-content">
                            <div class="text-left dib">
                                <div class="stat-text"><span class="count">{{$total_booking}}</span></div>
                                <div class="stat-heading">Total Booking</div>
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
                        <div class="stat-icon dib"><i class="ti-user text-warning border-warning"></i></div>
                        <div class="stat-content dib">Total Upcoming Puja
                            <div class="stat-text"></div>
                            <div class="stat-digit">{{$total_pending_puja}}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-one">
                        <div class="stat-icon dib"><i class="ti-user text-success border-success"></i></div>
                        <div class="stat-content dib">
                            <div class="stat-text">Total Complete Puja</div>
                            <div class="stat-digit">{{$total_complete_puja}}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-one">
                        <div class="stat-icon dib"><i class="ti-user text-danger border-danger"></i></div>
                        <div class="stat-content dib">
                            <div class="stat-text">Total Incomplete Puja</div>
                            <div class="stat-digit">{{$total_incomplete_puja}}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="content">
    @if (session('success'))
    <div class="sufee-alert alert with-close alert-success alert-dismissible fade show">

        <span class="badge badge-pill badge-success">Success</span>
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @elseif(session('error'))
    <div class="sufee-alert alert with-close alert-danger alert-dismissible fade show">
        <span class="badge badge-pill badge-danger">Error</span>
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Puja Booking List</strong>&nbsp;&nbsp;
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th>User Name</th>
                                    <th>Phone No</th>
                                    <th>Email Id</th>
                                    <th>Puja Name</th>
                                    <th>Purches Price</th>
                                    <th>Order Id</th>
                                    <th>Transaction Id</th>
                                    <th>Bookin Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($online_puja_count > 0)
                                @foreach($online_puja_details as $key => $online_puja)
                                <tr>
                                    <td class="serial">{{$key+1}}</td>
                                    <td>
                                        @if(!empty($online_puja->userName->full_name))
                                        {{$online_puja->userName->full_name}}
                                        @else
                                        N/A
                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($online_puja->userName->mobile))
                                        {{$online_puja->userName->mobile}}
                                        @else
                                        N/A
                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($online_puja->userName->email))
                                        {{$online_puja->userName->email}}
                                        @else
                                        N/A
                                        @endif
                                    </td>
                                    <td>{{$online_puja->pujaName->puja_name}}</td>
                                    <td> {{$online_puja->purches_price}} </td>
                                    <td> {{$online_puja->order_id}} </td>
                                    <td> {{$online_puja->transaction_id}} </td>

                                    @php
                                    $date = DateTime::createFromFormat('d-m-Y', $online_puja->booking_date);
                                    $booking_date = $date->format('d F Y');

                                    $time = DateTime::createFromFormat('H:i', $online_puja->booking_time);
                                    $booking_time = $time->format('h:i A');
                                    @endphp
                                    <td> {{$booking_date.'('.$booking_time.')'}}</td>
                                    <td>
                                        @if($online_puja->booking_status === '1')
                                        <button type="button" class="btn btn-success">Booking</button>
                                        @else
                                        <button type="button" class="btn btn-danger">Rearranging</button>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="ti-user"></span> <a href="" style="color: #09aeff;">View</a>&nbsp; &nbsp;&nbsp;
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