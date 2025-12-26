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
                        <div class="stat-icon dib flat-color-1">
                            <i class="pe-7s-cash"></i>
                        </div>
                        <div class="stat-content">
                            <div class="text-left dib">
                                <div class="stat-text">₹<span class="count">{{$totalAmount ?? 0}}</span></div>
                                <div class="stat-heading">Total Earning</div>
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
                                <div class="stat-text"><span class="count">{{count($data)}}</span></div>
                                <div class="stat-heading"> Puja Booking</div>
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
                        <strong class="card-title">Booking Puja List</strong>&nbsp;&nbsp;
                        <button  class="btn btn-success" onclick="downloadTableAsExcel()"> <i class="fa-solid fa-file-excel"></i> Download as Excel</button> &nbsp; &nbsp;
                        {{-- <button class="btn btn-secondary" onclick="downloadTableAsPDF()"><i class="fa-solid fa-file-pdf"></i> Download as PDF</button> --}}
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th>User Name</th>
                                    <th>Phone No</th>
                                    <th>Puja Name</th>
                                    <th>Puja Date</th>
                                    <th>Booking price</th>
                                    <th>Booking Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($data) > 0) { ?>
                                    @foreach($data as $key => $booking)
                                    <tr>
                                        <td>{{$key+1}}</td>
                                        <td>{{$booking->user->name ?? 'N/A'}}</td>
                                        <td>{{$booking->user->mobile ?? 'N/A'}}</td>
                                        <td>{{$booking->puja->name ?? 'N/A'}}</td>
                                        <td>{{$booking->puja_availability->date}} </td>
                                        <td>{{$booking->transaction->amount ?? '0'}}</td>
                                        <td>{{$booking->created_at ?? 'N/A'}}</td>
                                        

                                    </tr>
                                    @endforeach
                                <?php }?>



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