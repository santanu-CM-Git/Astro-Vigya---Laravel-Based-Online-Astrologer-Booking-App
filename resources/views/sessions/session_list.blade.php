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
                                <strong class="card-title">Filter</strong>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <form method="GET" action="{{ route('admin.session') }}">
                            <div class="row">
                                <!-- Status Dropdown -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="status">Status</label>
                                        <select class="form-control" id="status" name="status">
                                            <option value="">Select Status</option>
                                            <option value="1" {{ $status == '1' ? 'selected' : '' }}>Active</option>
                                            <option value="3" {{ $status == '3' ? 'selected' : '' }}>Cancelled</option>
                                            <option value="2" {{ $status == '2' ? 'selected' : '' }}>Completed</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Payment Type Dropdown -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="payment_type">Payment Type</label>
                                        <select class="form-control" id="payment_type" name="payment_type">
                                            <option value="">Select Payment Type</option>
                                            <option value="paid" {{ $payment_type == 'paid' ? 'selected' : '' }}>Paid</option>
                                            <option value="free" {{ $payment_type == 'free' ? 'selected' : '' }}>Free</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Date Range Input -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="date_range">Start Range</label>
                                        <input type="date" name="s_date" value="{{ $s_date }}" class="form-control" id="date_range" placeholder="Select Start Date">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="date_range">End Range</label>
                                        <input type="date" name="e_date" value="{{ $e_date }}" class="form-control" id="date_range" placeholder="Select End Date">
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-12 text-right">
                                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                                    <a href="{{ route('admin.session') }}" class="btn btn-secondary">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <strong class="card-title">{{ $title }}</strong>
                                <button class="btn btn-success" onclick="downloadTableAsExcel()"> 
                                    <i class="fa-solid fa-file-excel"></i> Download as Excel
                                </button> &nbsp; &nbsp;
                                {{-- <button class="btn btn-secondary" onclick="downloadTableAsPDF()">
                                    <i class="fa-solid fa-file-pdf"></i> Download as PDF
                                </button> --}}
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
                                @foreach($data as $val)
                                    <tr>
                                        <td>{{ $val->uuid ?? 'N/A' }}</td>
                                        <td>{{ $val->session_request_dt ?? 'N/A' }}</td>
                                        <td>{{ $val->astrologer->display_name ?? 'N/A' }}</td>
                                        <td>{{ $val->user->display_name ?? 'N/A' }}</td>
                                        <td>{{ $val->cost == 0 ? 'Free' : 'Paid' }}</td>
                                        <td>{{ $val->service_rate ?? 0}}</td>
                                        <td>{{ number_format($val->cost ?? 0, 2) }}</td>
                                        <td>{{ $val->platform_fees ?? 0}}</td>
                                        <td>{{ $val->session_status == 2 ? 'Completed' : ($val->session_status == 1 ? 'Active' : 'Cancelled') }}</td>
                                    </tr>
                                
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-4">
                            {{ $data->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
