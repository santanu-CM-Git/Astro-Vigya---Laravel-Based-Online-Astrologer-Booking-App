@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="breadcrumbs">
    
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
                                <div class="stat-text"><span class="count">{{count($data)}}</span></div>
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
                    <div class="stat-widget-five">
                        <div class="stat-icon dib flat-color-1">
                            <i class="pe-7s-cash"></i>
                        </div>
                        <div class="stat-content">
                            <div class="text-left dib">
                                <div class="stat-text">₹<span class="count">{{$totalAmount ?? 0}}</span></div>
                                <div class="stat-heading">Total Purchase</div>
                            </div>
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
                        <strong class="card-title">Online Puja List</strong>&nbsp;&nbsp;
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
                                    <th>Puja Name</th>
                                    <th>Booking Date</th>
                                    <th>Booking price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($data) > 0) { ?>
                                    @foreach($data as $key => $puja)
                                    <tr>
                                        <td>{{$key+1}}</td>
                                        <td>{{$puja->astrologer->full_name ?? 'N/A'}}</td>
                                        <td>{{$puja->astrologer->mobile ?? 'N/A'}}</td>
                                        <td>{{$puja->puja->name ?? 'N/A'}}</td>
                                        <td>{{$puja->puja_availability->date}}</td>
                                        <td>{{$puja->transaction->amount ?? '0'}}</td>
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
</script>



<script type="text/javascript">
    $(document).ready(function() {
        $('#bootstrap-data-table-export').DataTable();
    });
</script>

@endsection