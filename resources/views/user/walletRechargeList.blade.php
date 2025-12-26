@extends('adminLayout.adminHeader')
@section('admin-page')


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
                            <li class="active">wallet-Recharge</li>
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
                                <div class="stat-text">₹<span class="count">{{$total_spend ?? 0}}</span></div>
                                <div class="stat-heading">Total Spend</div>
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
                        <div class="stat-icon dib flat-color-1">
                            <i class="pe-7s-cash"></i>
                        </div>
                        <div class="stat-content">
                            <div class="text-left dib">
                                <div class="stat-text">₹<span class="count">{{$wallet->balance ?? 0}}</span></div>
                                <div class="stat-heading">Wallet available balance</div>
                            </div>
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
                                <strong class="card-title"> Spending List</strong>&nbsp;&nbsp;
                                <button class="btn btn-success" onclick="downloadTableAsExcel()"><i class="fa-solid fa-file-excel"></i> Download as Excel</button> &nbsp; &nbsp;
                                {{-- <button class="btn btn-secondary" onclick="downloadTableAsPDF()"><i class="fa-solid fa-file-pdf"></i> Download as PDF</button> --}}

                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th>Type</th>
                                    <th>Amount (₹)</th>
                                    <th>GST (18%)</th>
                                    <th>Total Amount (₹)</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($transactions) > 0)
                                @foreach($transactions as $key => $data)
                                <tr>
                                    <td class="serial">{{$key+1}}</td>
                                    <td>{{ $data->transaction_type ?? ''}}</td>
                                    <td>{{ $data->amount ?? 0}}</td>
                                    <td>{{ $data->gst ?? 0}}</td>
                                    <td>{{ $data->amount + $data->gst }}</td>
                                    <td> {{$data->created_at }} </td>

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



<script type="text/javascript">
    $(document).ready(function() {
        $('#bootstrap-data-table-export').DataTable();
    });
</script>

@endsection