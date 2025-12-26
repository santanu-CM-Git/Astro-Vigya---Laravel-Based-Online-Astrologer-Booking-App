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
                        <form method="GET" action="{{ route('remedies.booking') }}">
                            <div class="row">
                                <!-- Date Range Input -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="date_range">Start Range</label>
                                        <input type="date" name="s_date" value="{{ $s_date ?? '' }}" class="form-control" id="date_range" placeholder="Select Start Date">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="date_range">End Range</label>
                                        <input type="date" name="e_date" value="{{ $e_date ?? '' }}" class="form-control" id="date_range" placeholder="Select End Date">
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
                        <strong class="card-title">Puja Bookings</strong>&nbsp;&nbsp;
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th class="avatar">Puja Image</th>
                                    <th>Puja Name</th>
                                    <th>Puja Date</th>
                                    <th>User</th>
                                    <th>Astrologer</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($booking_data) > 0)
                                @foreach($booking_data as $key => $booking)
                               
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>
                                        <div class="round-img">
                                            @php
                                                $images = $booking->puja->images[0] ?? '';
                                            @endphp
                                            <img class="rounded-circle" src="{{ $images }}" alt="" style="height:78px;max-width:66px">                                                    
                                            
                                        </div>
                                    </td>
                                    <td>{{$booking->puja->name ?? ''}}</td>
                                    <td>{{ $booking->PujaDates->date ?? '' }}</td>
                                    <td>{{$booking->user->full_name ?? 'N/A'}} - {{$booking->user->mobile ?? ''}}</td>
                                    <td>{{$booking->astrologer->full_name ?? ''}}</td>
                                    <td>{{$booking->transaction->amount ?? 0}}</td>
                                                                        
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




<script type="text/javascript">
    function confirmDelete() {
        return confirm('Are you sure you want to delete this puja ?');
    }
</script>

<script>
    function toggleDescription(index) {
        var shortDescription = document.getElementsByClassName('short-description')[index];
        var fullDescription = document.getElementsByClassName('full-description')[index];
        var dots = document.getElementsByClassName('dots')[index];
        var button = document.getElementsByClassName('badge badge-pill badge-primary')[index];

        if (fullDescription.style.display === "none") {
            shortDescription.style.display = "none";
            dots.style.display = "none";
            fullDescription.style.display = "inline";
            button.innerHTML = "Read Less";
        } else {
            shortDescription.style.display = "inline";
            dots.style.display = "inline";
            fullDescription.style.display = "none";
            button.innerHTML = "Read More";
        }
    }
</script>

@endsection