@extends('adminLayout.adminHeader')
@section('admin-page')


<div class="content">
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                {{-- <div class="card">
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
                </div> --}}


                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Availability & Puja Bookings</strong>&nbsp;&nbsp;
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th class="avatar">Puja Image</th>
                                    <th>Puja Name</th>
                                    <th>Puja Date</th>
                                    {{-- <th>User</th> --}}
                                    <th>Astrologer</th>
                                    <th>Booking Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($avilabilities) > 0)
                                @foreach($avilabilities as $key => $avilability)
                                
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>
                                        <div class="round-img">
                                            @php
                                                $images = $avilability->puja->images[0] ?? '';
                                            @endphp
                                            <img class="rounded-circle" src="{{ $images }}" alt="" style="height:78px;max-width:66px">                                                    
                                            
                                        </div>
                                    </td>
                                    <td>{{$avilability->puja->name ?? ''}}</td>
                                    <td>{{ $avilability->puja_dates->date ?? '' }}</td>
                                    {{-- <td>{{$avilability->user->full_name ?? 'N/A'}} - {{$booking->user->mobile}}</td> --}}
                                    <td>{{$avilability->astrologer->full_name ?? ''}}</td>
                                    <td>{{$avilability->puja_booking != null ? 'Yes' : 'No' }}</td>
                                    <td>
                                        @if ($avilability->puja_booking != null) 
                                        <a href="#" class="open-user-details" 
                                        data-name="{{ $avilability->user->full_name ?? 'N/A' }}" 
                                        data-mobile="{{ $avilability->user->mobile ?? 'N/A' }}" 
                                        data-date="{{ $avilability->puja_dates->date ?? 'N/A' }}" 
                                        data-st="{{ $avilability->st ?? 'N/A' }}" 
                                        data-et="{{ $avilability->et ?? 'N/A' }}" 
                                        data-toggle="modal" 
                                        data-target="#userDetailsModal">Details</a>
                                        @endif
                                    </td>
                                                                        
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



<!-- User Details Modal -->
<div class="modal fade" id="userDetailsModal" tabindex="-1" role="dialog" aria-labelledby="userDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userDetailsModalLabel">User Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="user-details-content">
                    <!-- Content will be dynamically loaded here -->
                    <p><strong>Name:</strong> <span id="user-name"></span></p>
                    <p><strong>Mobile:</strong> <span id="user-mobile"></span></p>
                    <p><strong>Date:</strong> <span id="user-date"></span></p>
                    <p><strong>Start time:</strong> <span id="user-st"></span></p>
                    <p><strong>End time:</strong> <span id="user-et"></span></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Listen for click events on the "Details" link
        document.querySelectorAll('.open-user-details').forEach(function (element) {
            element.addEventListener('click', function () {
                // Get data attributes
                const name = this.getAttribute('data-name');
                const mobile = this.getAttribute('data-mobile');
                const date = this.getAttribute('data-date');
                const st = this.getAttribute('data-st');
                const et = this.getAttribute('data-et');

                // Populate modal fields
                document.getElementById('user-name').innerText = name;
                document.getElementById('user-mobile').innerText = mobile;
                document.getElementById('user-date').innerText = date;
                document.getElementById('user-st').innerText = st;
                document.getElementById('user-et').innerText = et;
            });
        });
    });
</script>


@endsection