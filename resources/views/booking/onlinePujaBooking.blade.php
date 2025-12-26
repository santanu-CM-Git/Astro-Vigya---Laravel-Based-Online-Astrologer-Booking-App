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
                            <li><a href="#">Booking</a></li>
                            <li class="active">online-Puja</li>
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
                            <i class="fa-solid fa-book"></i>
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
                        <div class="stat-icon dib"><i class="fa-solid fa-book text-warning border-warning"></i></div>
                        <div class="stat-content dib"> Upcoming Puja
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
                        <div class="stat-icon dib"><i class="fa-solid fa-book text-success border-success"></i></div>
                        <div class="stat-content dib">
                            <div class="stat-text"> Complete Puja</div>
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
                        <div class="stat-icon dib"><i class="fa-solid fa-book text-danger border-danger"></i></div>
                        <div class="stat-content dib">
                            <div class="stat-text"> Incomplete Puja</div>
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
                        <div class="row">
                            <div class="col-6">
                                <strong class="card-title">Puja Booking List</strong>&nbsp;&nbsp;
                                <button class="btn btn-success" onclick="downloadTableAsExcel()"> <i class="fa-solid fa-file-excel"></i> Download as Excel</button> &nbsp; &nbsp;
                                {{-- <button class="btn btn-secondary" onclick="downloadTableAsPDF()"><i class="fa-solid fa-file-pdf"></i> Download as PDF</button> --}}

                            </div>
                            <div class="col-6">
                                <div class="row">
                                    <form method="post" action="{{url('online-puja-list-wishe-time')}}">
                                        @csrf
                                        <!-- <select name="time" id="status">
                                            <option value="" selected>-- select --</option>
                                            <option value="all">All</option>
                                            <option value="today">Today</option>
                                            <option value="yesterday">Yesterday</option>
                                        </select> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; -->

                                        <label for="startDate"><i class="fa-solid fa-calendar-days"></i> Start Date</label>
                                        <input type="date" id="startDate" name="startDate" value=""> &nbsp; &nbsp;
                                        <label for="startDate"><i class="fa-solid fa-calendar-days"></i> End Date</label>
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
                                    <th>Contact</th>
                                    <th>Astrologer Name</th>
                                    <th>Astrologer Price (₹)</th>
                                    <th>Puja Duration </th>
                                    <th>Puja Name</th>
                                    <th>Total Amount (₹)</th>
                                    <th>Booking Date</th>
                                    <th>Puja Status</th>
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
                                        <span><i class="fa-solid fa-phone"></i> Mobile : </span>{{$online_puja->userName->mobile ?? N/A}} <br>
                                        <span><i class="fa-solid fa-envelope"></i> Email : </span>{{$online_puja->userName->email ?? N/A}}
                                    </td>
                                    <td>
                                        {{$online_puja->astrologerName->display_name ?? 'N/A'}}
                                    </td>
                                    <td> {{$online_puja->puja_price ?? 'N/A'}} </td>
                                    <td> <i class="fa-solid fa-clock"></i> {{$online_puja->duration ?? '00:00'}} </td>
                                    <td>{{$online_puja->pujaName->puja_name}}</td>
                                    <td> {{$online_puja->purches_price}} </td>

                                    @php
                                    $date = DateTime::createFromFormat('Y-m-d', $online_puja->booking_date);
                                    $booking_date = $date->format('d F Y');
                                    @endphp
                                    <td> {{$booking_date}}</td>
                                    <td>
                                        @if($online_puja->puja_status === '1')
                                        <button type="button" class="btn btn-success"><i class="fa-solid fa-thumbs-up"></i> Complete</button>
                                        @elseif($online_puja->puja_status === '0')
                                        <button type="button" class="btn btn-warning"><i class="fa-solid fa-tag"></i> Upcoming</button>
                                        @else
                                        <button type="button" class="btn btn-danger"><i class="fa-solid fa-xmark"></i> Incomplete</button>
                                        @endif
                                    </td>
                                    @if($online_puja->puja_status === '0' ||$online_puja->puja_status === '2')
                                    <td>
                                        <form action="{{url('complete-incomplete-puja-status',$online_puja->id)}}" method="post">
                                            @csrf
                                            <div class="row ">
                                                <div class="col-md-6">
                                                    <select class="form-control" name="puja_status" id="blocked_by_admin">
                                                        <option value="" selected>--select--</option>
                                                        <option value="1" class="btn btn-outline-success">Complete</option>
                                                        <option value="2" class="btn btn-outline-danger">Incomplete</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="submit" name="submit" value="Submit" class="btn btn-primary">
                                                </div>
                                            </div>
                                        </form>
                                    </td>
                                    @else
                                    <td><span class="badge badge-success"> Puja Complete</span></td>
                                     
                                    @endif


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

<!-- <script>
    function filter(x) {
        var status = $('#status').val();

        $.ajax({
            url: "{{ route('withdrawal.list') }}",
            type: "POST",
            data: {
                "_token": "{{ csrf_token() }}",
                status: status,
            },
            success: function(response) {
                if (response) {
                    console.log(response);
                    $('#table_tbody').html(response);
                }

            },
        });
    }
</script> -->

@endsection