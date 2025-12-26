@extends('adminLayout.adminHeader')
@section('admin-page')


<div class="content">
   
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">

                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <strong class="card-title">{{ $title }}</strong>
                                <button class="btn btn-success" onclick="downloadTableAsExcel()"> <i class="fa-solid fa-file-excel"></i> Download as Excel</button> &nbsp; &nbsp;
                                {{-- <button class="" onclick="downloadTableAsPDF()"><i class="fa-solid fa-file-pdf"></i> Download as PDF</button>&nbsp;&nbsp;&nbsp;&nbsp; --}}
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Session Id</th>
                                    <th>Date Time</th>
                                    <th>Astrologer Name</th>
                                    <th>User Name</th>
                                    <th>Type</th>
                                    <th>Rate</th>
                                    <th>Cost</th>
                                    <th>P Commission</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="table_tbody">
                                @if (!empty($data))
                                    @foreach($data as $key => $val)
                                        <tr>
                                            <td>{{$val->uuid ?? 'N/A'}}</td>                                            
                                            <td>{{$val->session_request_dt ?? 'N/A'}}</td>
                                            <td>{{ $val->astrologer->display_name ?? 'N/A' }}</td>
                                            <td>{{ $val->user->display_name ?? 'N/A' }}</td>
                                            <td>{{ $val->cost==0 ? 'Free' : 'Paid'}}</td>
                                            <td>{{ $val->service_rate ?? 0}}</td>
                                            <td>{{ $val->cost ?? 0}}</td>
                                            <td>{{ $val->platform_fees ?? 0}}</td>
                                            <td>{{ $val->session_status == 2 ? 'Completed' : 
                                                ($val->session_status == 1 ? 'Active' : 
                                                ($val->session_status == 3 ? 'Cancelled' : 'Requested')) }}</td>
                                            
                                        </tr>
                                    @endforeach

                                @endif

                            </tbody>
                            <div class="d-flex justify-content-center mt-4">
                            {{ $data->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- .animated -->
</div><!-- .content -->





@endsection