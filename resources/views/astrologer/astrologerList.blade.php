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
                                <strong class="card-title">Astrologer List</strong>
                                {{-- <a href="{{route('astrologer.add')}}" class="btn btn-success"><i class="fa-solid fa-user-plus"></i> Add </a>&nbsp;&nbsp;&nbsp;&nbsp; --}}
                                <a class="btn btn-success" href="{{ route('astrologer.list.export') }}"> <i class="fa-solid fa-file-excel"></i> Download as Excel</a> &nbsp; &nbsp;
                                
                            </div>
                            
                        </div>


                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('astrologer.list') }}" class="mb-4">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search by name, mobile, or email" value="{{ request('search') }}">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-primary">Search</button>
                                </div>
                            </div>
                        </form>

                        <table id="" class="table table-striped table-bordered">
                            {{-- bootstrap-data-table --}}
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Astrologer Name</th>
                                    <th>contact</th>
                                    <th>Plate Form Fees (%)</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                    <!-- <th> Remedies</th> -->
                                    <th>Consultation</th>
                                    <th>Balance</th>
                                    <th>Joining Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="table_tbody">
                                @if (!empty($astrologerList))
                                    @foreach($astrologerList as $key => $astrologer)
                                    {{-- @php dd($astrologer->extra['session_count'] ) @endphp --}}
                                        <tr>
                                                <td class="avatar">
                                                    <div class="round-img">
                                                        <a href="#"><img class="rounded-circle" src="{{ $astrologer->profile_pic }}" alt="Profile image" style="width: 100px;height: 100px;"></a>
                                                    </div>
                                                    <span class="badge badge-warning">★ {{$astrologer->extra['rating'] ?? 0}}</span><br>

                                                    @if($astrologer->extra['session_count'])
                                                    <span class="badge badge-warning">New</span>
                                                    @endif

                                                    @if(isset($astrologer->astrologer_details->active_status) && $astrologer->astrologer_details->active_status==1)
                                                    <span class="badge badge-warning">Online</span>
                                                    @elseif(isset($astrologer->astrologer_details->active_status) && $astrologer->astrologer_details->active_status==0)
                                                    <span class="badge badge-warning">Offline</span>
                                                    @else
                                                    <span class="badge badge-warning">Registration Not Completed</span>
                                                    @endif

                                                </td>

                                            <td>{{$astrologer->full_name ?? 'N/A'}}</td>
                                            
                                            <td> <span><i class="fa fa-phone-square"></i> </span> {{$astrologer->mobile ?? 'N/A'}} , <br>
                                                <span> <i class="fa fa-envelope"></i> </span> {{$astrologer->email?? 'N/A'}}
                                            </td>


                                            <td>
                                                {{ $astrologer->plateform_fees->plateform_fees ?? '0' }} 
                                                <a href="{{ route('astrologer.edit', [$astrologer->id]) }}" style="color: #09aeff;">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                            </td>

                                            <td>
                                                
                                                @if($astrologer->status == '1')
                                                <span class="badge badge-success" style="background-color: green;">Active</span>
                                                @elseif($astrologer->status == '0')
                                                <span class="badge badge-warning" style="background-color: orange;">Pending</span>
                                                @elseif($astrologer->status == '2')
                                                <span class="badge badge-warning" style="background-color: orange;">hold</span>
                                                @elseif($astrologer->status == '3')
                                                <span class="badge badge-warning" style="background-color: rgb(224, 17, 17);">Reject</span>
                                                @elseif($astrologer->status == '4')
                                                <span class="badge badge-danger" style="background-color: rgb(8, 6, 6);">Blocked</span>
                                                @endif
                                            </td>

                                            <td>
                                                @if(isset($astrologer->astrologer_details))
                                                <a href="{{route('astrologer.details',$astrologer->id)}}"> <span class="btn btn-sm btn-outline-info"><i class="fa fa-eye"></i> View</span></a>
                                                @endif
                                            </td>
                                            
                                            
                                            <td>
                                                    @if($astrologer->status !== '0')
                                                    <a href="{{route('puja.earning',$astrologer->id)}}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fa fa-asterisk"></i> Puja</a> <br>
                                                    @endif

                                                    <a href="{{route('astrology.earning',$astrologer->id)}}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa fa-heart"></i> Astrology</a> <br>
                                                    <a href="{{route('astrologer.withdrawal',$astrologer->id)}}" target="_blank" class="btn btn-sm btn-outline-success"><i class="fa fa-money"></i> Withdrawal</a>
                                                
                                            </td>
                                            
                                            <td>
                                                <i class="fa fa-inr"></i>{{ number_format($astrologer->extra['bal'] ?? 0, 2) }}
                                            </td>
                                            <td>
                                                {{ $astrologer->created_at }}
                                            </td>
                                            <td>
                                                @if($astrologer->blocked_by_admin == '0')
                                                <span class="badge badge-success" style="background-color: green;">Unblock</span>
                                                @else
                                                <span class="badge badge-danger" style="background-color: red;">Block</span>
                                                @endif

                                            </td>
                                        </tr>
                                    @endforeach

                                @endif

                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-4">
                            {{ $astrologerList->links('pagination::bootstrap-4') }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- .animated -->
</div><!-- .content -->



@endsection