@extends('adminLayout.adminHeader')
@section('admin-page')

<?php

$baseurl =  url('/');

use App\Models\User\ShippingAddress;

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
                            <li><a href="#">Booking</a></li>
                            <li class="active">online-Store</li>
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
                            <i class="fa-solid fa-briefcase"></i>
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
                        <div class="stat-icon dib"><i class="fa-solid fa-truck-fast text-success border-success"></i></div>
                        <div class="stat-content dib">
                            <div class="stat-text"> Complete Delivery</div>
                            <div class="stat-digit">{{$total_complete_delivery}}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-one">
                        <div class="stat-icon dib"><i class="fa-solid fa-truck-fast text-warning border-warning"></i></div>
                        <div class="stat-content dib">
                            <div class="stat-text"> Pending Delivery</div>
                            <div class="stat-digit">{{$total_incomplete_delivery}}</div>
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
                        <div class="row">
                            <div class="col-6">
                                <strong class="card-title">Store Booking List</strong>&nbsp;&nbsp;
                                <button class="btn btn-success" onclick="downloadTableAsExcel()"><i class="fa-solid fa-file-excel"></i> Download as Excel</button> &nbsp; &nbsp;
                                {{-- <button class="btn btn-secondary" onclick="downloadTableAsPDF()"> <i class="fa-solid fa-file-pdf"></i> Download as PDF</button> --}}

                            </div>
                            <div class="col-6">
                                <div class="row">
                                <select name="time" id="status" onChange="deliveryStatus()">
                                            <option value="all" selected>-- select --</option>
                                            <option value="0">Pending</option>
                                            <option value="1">Complete</option>
                                            <option value="2">Cancel</option>
                                        </select> &nbsp;&nbsp;&nbsp;&nbsp;
                                    <form method="post" action="{{url('online-store-list-wishe-time')}}">
                                        @csrf

                                        <i class="fa-solid fa-calendar-days"></i> <label for="startDate">Start Date</label>
                                        <input type="date" id="startDate" name="startDate" value=""> &nbsp; &nbsp;
                                        <i class="fa-solid fa-calendar-days"></i> <label for="startDate">End Date</label>
                                        <input type="date" id="startDate" name="endDate" value="">
                                        <input type="submit" name="submit" value="Submit" class="btn btn-primary" style="border-radius: 6px;">
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th>User Name</th>
                                    <th>Address</th>
                                    <th>Product Name</th>
                                    <th>Quantity</th>
                                    <th>Product Price (₹)</th>
                                    <th>GST (18%)</th>
                                    <th>Total Amount (₹)</th>
                                    <th>Booking Date</th>
                                    <th>Delivery Status </th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="table_tbody">
                                @if($online_store_count > 0)
                                @foreach($online_strore_details as $key => $online_store)
                                <tr>
                                    <td class="serial">{{$key+1}}</td>
                                    <td>
                                        @if(!empty($online_store->userName->full_name))
                                        {{$online_store->userName->full_name}}
                                        @else
                                        N/A
                                        @endif
                                    </td>
                                    <?php
                                    $address_details = ShippingAddress::where(['user_id' => $online_store->user_id, 'status' => '1'])
                                        ->select('mobile', 'pincode', 'city_name', 'flat_no', 'locality', 'landmark', 'state_id')->with('state')->first();
                                    ?>
                                    <td><i class="fa-solid fa-location-dot"></i> Location : {{$address_details->locality ?? ''}} ,{{$address_details->landmark ?? ''}} ,{{$address_details->state->state_name}},
                                        {{$address_details->city_name}}, Pincode - {{$address_details->pincode}} <br>
                                        Mobile: {{$address_details->mobile ?? ''}} <br>
                                        Email: {{$online_store->userName->email ?? ''}}
                                    </td>

                                    <td>{{$online_store->storeCategoryName->category_name}} ( {{$online_store->storeSubCategoryName->product_name}}) </td>
                                    <td> {{$online_store->quantity}} </td>
                                    <td> {{$online_store->product_price}} </td>
                                    <td> {{$online_store->gst_price}} </td>
                                    <td> {{$online_store->purches_price}} </td>

                                    @php
                                    $date = DateTime::createFromFormat('Y-m-d', $online_store->booking_date);
                                    $booking_date = $date->format('d F Y');

                                    @endphp
                                    <td> {{$booking_date.'('.$online_store->booking_time.')'}}</td>
                                    <td>
                                        @if($online_store->delivery_status === '1')
                                        <button type="button" class="btn btn-success"><i class="fa-solid fa-thumbs-up"></i> Complete </button>
                                        @elseif($online_store->delivery_status === '0')
                                        <button type="button" class="btn btn-warning"><i class="fa-solid fa-truck-fast"></i> Ongoing</button>
                                        @else
                                        <button type="button" class="btn btn-danger"><i class="fa-solid fa-thumbs-down"></i> Cancel</button>
                                        @endif
                                    </td>
                                    <td>
                                        @if($online_store->delivery_status === '0')
                                        <!-- <form action="{{url('complete-incomplete-delivery-status',$online_store->id)}}" method="post">
                                            @csrf -->
                                        <div class="row ">
                                            <div class="col-md-12">
                                                <select class="form-control" name="delivery_status" id="blocked_by_admin" onChange="statusChange({{$online_store->id}})">
                                                    <option value="" selected >--select--</option>
                                                    <option value="1" class="btn btn-outline-success">Complete</option>
                                                    <option value="2" class="btn btn-outline-danger">Cancel</option>
                                                </select>
                                            </div>
                                            <!-- <div class="col-md-2">
                                                    <input type="submit" name="submit" value="Submit" class="btn btn-primary">
                                                </div> -->
                                        </div>
                                        <!-- </form> -->
                                        @elseif($online_store->delivery_status === '1')
                                        <span class="badge badge-success"><i class="fa-solid fa-check"></i> Complete delivery</span>
                                        @elseif($online_store->delivery_status === '2')
                                        <span class="badge badge-danger"><i class="fa-solid fa-xmark"></i> Cancel delivery</span>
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

<script>
    function statusChange(storeId) {
        var status = document.getElementById("blocked_by_admin").value;
        console.log('Selected Store ID:', storeId);
        console.log(status);
        $.ajax({
            url: "{{ route('change.deliveryStatus') }}",
            type: 'POST',

            data: {
                "_token": "{{ csrf_token() }}",
                status: status,
                storeId: storeId,
            },
            success: function(response) {

                console.log(response);
                // $('#table_tbody').html(response);
                //alert('Status updated successfully');
                location.reload();
            },
            
        });

    }

    function deliveryStatus() {
        var status = document.getElementById("status").value;
        console.log(status);
        $.ajax({
            url: "{{ route('delivery.list') }}",
            type: 'POST',

            data: {
                "_token": "{{ csrf_token() }}",
                status: status
            },
            success: function(response) {

                console.log(response);
                $('#table_tbody').html(response);
                //alert('Status updated successfully');
                //location.reload();
            },
            
        });

    }
</script>

@endsection