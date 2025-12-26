@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="breadcrumbs">
    <div class="card">
        <div class="card-header">
            <strong class="card-title">User Details</strong>
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <tr>
                    <td>Full Name</td>
                    <td>{{ $user_details['full_name'] ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td>Gender</td>
                    <td>{{ $user_details['gender'] ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td>Date of birth</td>
                    <td>{{ $user_details['dob'] ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>{{ $user_details['email'] ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td>Wallet Balance</td>
                    <td>{{ $wallet->balance ?? 0}}</td>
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
                                <div class="stat-text"><span class="count">{{$total_session ?? 0}}</span></div>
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
                            <div class="stat-digit">{{$total_session_time ?? 0}}</div>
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
                            <div class="stat-text">Total Complete Session</div>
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
                            <div class="stat-text">Total Cancel Session</div>
                            <div class="stat-digit">{{$incomplete_session ?? 0}}</div>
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
                        <button  class="btn btn-success" onclick="downloadTableAsExcel()">Download as Excel</button> &nbsp; &nbsp;
                        {{-- <button class="btn btn-secondary" onclick="downloadTableAsPDF()">Download as PDF</button> --}}
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th>Astrologer Name</th>
                                    <th>Phone No</th>
                                    <th>Session Date</th>
                                    <th>Total session Time</th>
                                    <th>Call / Chat</th>
                                    <th>Total Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($total_session > 0) { ?>
                                    @foreach($session_details as $key => $session)
                                        @php
                                        $date = new DateTime($session->session_date);
                                        $formattedDate = $date->format('d F Y');
                                        @endphp
                                    <tr>
                                        <td>{{$key+1}}</td>
                                        <td>{{$session->astrologerName->full_name ?? 'N/A'}}</td>
                                        <td>{{$session->astrologerName->mobile ?? 'N/A'}}</td>
                                        <td>{{$formattedDate}} </td>
                                        <td>{{round($session->total_session_time) ?? '00.00'}}</td>
                                        <td>{{$session->chat === '1' ? 'Chat' : 'Call'}}</td>
                                        <td>{{$session->cost ?? '0'}}</td>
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