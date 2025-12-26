@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="breadcrumbs">
    <div class="card">
        <div class="card-header">
            <strong class="card-title">Astrologer Details</strong>&nbsp;&nbsp;
        </div>
        <div class="card-body">
            <table id="" class="table table-striped table-bordered">
                <tr>
                    <td>Name</td>
                    <td>{{ $astrologer->full_name ?? ''}}</td>
                </tr>
                <tr>
                    <td>Phone No</td>
                    <td>{{ $astrologer->mobile ?? ''}}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>{{ $astrologer->email ?? ''}}</td>
                </tr>
            
            </table>
        </div>
    </div>



    <div class="row">
        
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-five">
                        <div class="stat-icon dib flat-color-2">
                            <i class="pe-7s-cart"></i>
                        </div>
                        <div class="stat-content">
                            <div class="text-left dib">
                                <div class="stat-text"><span class="count">{{$total_session}}</span></div>
                                <div class="stat-heading">Total Seesion</div>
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
                        <div class="stat-icon dib"><i class="ti-user text-danger border-danger"></i></div>
                        <div class="stat-content dib">
                            <div class="stat-text">Total Session Time</div>
                            <div class="stat-digit">{{$total_session_time ?? ''}}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-five">
                        <div class="stat-icon dib flat-color-1">
                            <i class="pe-7s-cash"></i>
                        </div>
                        <div class="stat-content">
                            <div class="text-left dib">
                                <div class="stat-text">₹<span class="count">{{$balance ?? 0}}</span></div>
                                <div class="stat-heading">Total Earning Balance</div>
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
                        <div class="stat-icon dib"><i class="ti-user text-success border-success"></i></div>
                        <div class="stat-content dib">
                            <div class="stat-text">Completed Session</div>
                            <div class="stat-digit">{{$complete_session ?? 0}}</div>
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
                            <div class="stat-text">Canceled Session</div>
                            <div class="stat-digit">{{$incomplete_session ?? 0}}</div>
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
                            <div class="stat-text">Active Session</div>
                            <div class="stat-digit">{{$active_session ?? 0}}</div>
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
                        <strong class="card-title">Consultation List</strong>&nbsp;&nbsp;
                        <button class="btn btn-success" onclick="downloadTableAsExcel()">Download as Excel</button> &nbsp; &nbsp;
                        {{-- <button class="btn btn-secondary" onclick="downloadTableAsPDF()">Download as PDF</button> --}}
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th>User Name</th>
                                    <th>User Phone No</th>
                                    <th>Session Date</th>
                                    <th>Total session Time</th>
                                    <th>Total Cost</th>
                                    {{-- <th>Comission</th> --}}
                                    <th>Earnning</th>
                                    <th>Status</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                {{-- {{ $session_details }} --}}
                                <?php if (count($session_details) > 0) { ?>
                                    @foreach($session_details as $key => $session)
                                        @php
                                        $date = new DateTime($session->session_date);
                                        $formattedDate = $date->format('d F Y');
                                        @endphp

                                    <tr>
                                        <td>{{$key+1}}</td>
                                        <td>{{$session->userName->full_name ?? 'N/A'}}</td>
                                        <td>{{$session->userName->mobile ?? 'N/A'}}</td>
                                        
                                        <td>{{$formattedDate}} </td>
                                        <td>{{$session->total_session_time ?? '00.00'}}</td>
                                        <td>{{$session->cost ?? '0'}}</td>
                                        {{-- <td>{{$session->platform_commision ?? '0'}}</td> --}}
                                        <td>{{ $session->cost - $session->platform_commision }}</td>
                                        <td>
                                            @if($session->session_status == '0')
                                            <span class="badge badge-warning">Pending</span>
                                            @elseif($session->session_status == '1')
                                            <span class="badge badge-warning">On Going</span>
                                            @elseif($session->session_status == '2')
                                            <span class="badge badge-success">Complete</span>
                                            @else
                                            <span class="badge badge-danger">Incomplete</span>
                                            @endif
                                        </td>
                                        


                                    </tr>
                                    @endforeach
                                <?php } ?>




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
    $(document).ready(function() {
    $('#bootstrap-data-table').DataTable();
});
</script>

@endsection