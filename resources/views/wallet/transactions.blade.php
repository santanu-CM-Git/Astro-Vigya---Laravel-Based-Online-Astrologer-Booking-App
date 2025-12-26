@extends('adminLayout.adminHeader')
@section('admin-page')


<div class="content">
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Transactions List</strong>
                        
                    </div>

                    <div class="card-body">
                        <form method="GET" action="{{ route('transaction.index') }}">
                            <div class="row">
                                                                

                                <!-- Date Range Input -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="date_range">Start Range</label>
                                        <input type="date" name="s_date" value="{{ $sdate }}" class="form-control" id="date_range" placeholder="Select Start Date">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="date_range">End Range</label>
                                        <input type="date" name="e_date" value="{{ $edate }}" class="form-control" id="date_range" placeholder="Select End Date">
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-12 text-right">
                                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                                    <a href="{{ route('transaction.index') }}" class="btn btn-secondary">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>


                <div class="card">
                    <div class="card-header">
                        <div class="row">
                        <table id="" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th>Date</th>
                                    <th class="avatar">User</th>
                                    <th class="avatar">Mobile</th>
                                    <th class="avatar">Amount</th>
                                    <th class="avatar">Type</th>
                                    <th class="avatar">Transaction for</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(!empty($datas))
                                @foreach($datas as $key => $data)
                                <tr>
                                    <td class="serial">{{$key +1}}</td>
                                    <td>{{ $data->created_at }}</td>
                                    <td>{{$data->user->full_name ?? ''}}</td>
                                    <td>{{$data->user->mobile ?? ''}}</td>
                                    <td>{{$data->amount ?? 0}}</td>
                                    <td>{{$data->transaction_type ?? ''}}</td>
                                    <td>{{$data->transaction_for ?? ''}}</td>
                                    
                                    
                                </tr>
                                @endforeach
                                @endif

                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-4">
                            {{ $datas->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    </div> <!-- /.table-stats -->
                </div>
            </div>

        </div>

    </div>
</div>

<script type="text/javascript">
    function confirmDelete() {
        return confirm('Are you sure you want to delete this price ?');
    }
</script>



@endsection