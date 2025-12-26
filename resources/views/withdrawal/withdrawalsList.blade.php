@extends('adminLayout.adminHeader')
@section('admin-page')



<div class="content">
    
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Withdrawls List</strong>&nbsp;&nbsp;
                        <a href="#" class="btn btn-success" onclick="downloadTableAsExcel()"><i class="fa-solid fa-file-excel"></i> Download as Excel</a> &nbsp; &nbsp;
                        
                    </div>

                    <div class="card-body">
                        <form method="GET" action="{{ route('withdrawal.list') }}">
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
                                    <a href="{{ route('withdrawal.list') }}" class="btn btn-secondary">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <table id="" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th>Astrologer Name</th>
                                    <th>Phone No</th>
                                    <th>Withdrawal Amount (₹)</th>
                                    <th>Withdrawal date</th>
                                </tr>
                            </thead>
                            <tbody id="table_tbody">
                                <?php if (count($withdrawals) > 0) { ?>
                                    @foreach($withdrawals as $key => $withdrawal)
                                    <tr>
                                        <td>{{$key+1}}</td>
                                        <td>{{$withdrawal->astrologerName->full_name ?? 'N/A'}}</td>
                                        <td>{{$withdrawal->astrologerName->mobile ?? 'N/A'}}</td>
                                        <td>{{$withdrawal->withdrawal_amount ?? '0'}}</td>
                                        @php
                                        $date = new DateTime($withdrawal->withdrawl_date);
                                        $formattedDate = $date->format('d F Y');
                                        @endphp
                                        <td>{{$formattedDate}} </td>
                                        
                                    </tr>
                                    @endforeach
                                <?php } ?>

                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-4">
                            {{ $withdrawals->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div><!-- .animated -->
</div><!-- .content -->

<!-- Scripts -->
<script type="text/javascript">
    function confirmDelete() {
        return confirm('Are you sure you want to delete this ?');
    }
</script>


<script>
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
</script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


@endsection