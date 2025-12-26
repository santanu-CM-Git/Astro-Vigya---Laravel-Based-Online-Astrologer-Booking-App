@extends('adminLayout.adminHeader')
@section('admin-page')



<div class="content">
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">User List</strong>&nbsp;&nbsp; &nbsp;
                        <a href="{{ route('user.list.export') }}" class="btn btn-success"><i class="fa-solid fa-file-excel"></i> Download as Excel</a> &nbsp; &nbsp;
                        
                    </div>

                    <div class="card-body">
                        
                        <form method="GET" action="{{ route('user.list') }}" class="mb-4">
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
                                    <th>Profile image</th>
                                    <th>User Name</th>
                                    <th>Contact</th>
                                    <th>Wallet</th>
                                    <th>Status</th>
                                    <th>Consultation</th>
                                    <th>Remedies</th>
                                    <th>Purchase</th>
                                    <th>Wallet</th>
                                    <th>Joining Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($userCount > 0) { ?>
                                    @foreach($userList as $key => $user)
                                    <tr>
                                        <td class="avatar">
                                            <div class="round-img">
                                                <a href="#">
                                                    <img class="rounded-circle" 
                                                         src="{{$user->profile_pic}}" 
                                                         alt="profile-img" 
                                                         style="width: 100px; height: 100px;">
                                                </a>
                                        
                                                @php
                                                    // Count the number of sessions associated with the user
                                                    $sessionCount = $user->sessions;
                                                @endphp
                                        
                                                @if ($sessionCount === 0)
                                                    <span class="badge badge-success">New</span>
                                                @endif
                                            </div>
                                        </td>
                                        
                                        <td>{{$user->full_name ?? 'N/A'}}</td>
                                        
                                        <td>
                                            <span><i class="fa fa-phone-square"></i> </span>{{$user->mobile ?? 'N/A' }}<br>
                                            <span><i class="fa fa-envelope"></i> </span> {{$user->email ?? 'N/A' }}
                                        </td>

                                        <td><i class="fa fa-inr"></i>{{ $user->wallet->balance ?? 0 }}</td>

                                        <td>
                                            @if($user->status == '1')
                                            <span class="badge badge-success" >Approve</span>
                                            @elseif($user->status == '4')
                                            <span class="badge badge-danger" >Block</span>
                                            @else
                                            <span class="badge badge-danger" >Reject</span>
                                            @endif
                                        </td>

                                        <td>
                                            <a href="{{ route('user.astrology.page',$user->id)}}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fa fa-heart"></i> Astrology</a>
                                        </td>
                                        <td>
                                            <a href="{{ route('user.puja',$user->id) }}" target="_blank" class="btn btn-sm btn-outline-warning"><i class="fa fa-asterisk"></i> Puja</a>
                                        </td>
                                        <td>
                                            <a href="{{ route('user.orders',$user->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa fa-shopping-cart"></i> Order</a>
                                        </td>
                                        <td>
                                            @if (isset($user->wallet->balance))
                                            <a href="{{route('user.wallet.page',$user->id)}}" target="_blank" class="btn btn-sm btn-outline-info"><i class="fa fa-money"></i> Wallet</a>
                                            @endif
                                        </td>
                                        <td>{{ $user->created_at }}</td>
                                        <td>
                                            <select class="form-control-sm" name="blocked_by_admin" id="blocked_by_admin" onChange="adminBlockOrUnblock({{$user->id}},this.value)">
                                                <option value="0" class="btn btn-outline-success" {{ $user->blocked_by_admin == '0' ? 'selected' : '' }}>Unblock</option>
                                                <option value="1" class="btn btn-outline-danger" {{ $user->blocked_by_admin == '1' ? 'selected' : '' }}>Block</option>
                                            </select>
                                        </td>
                                    </tr>
                                    @endforeach
                                <?php } ?>

                            </tbody>

                            
                        </table>
                        <div class="d-flex justify-content-center mt-4">
                            {{ $userList->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div><!-- .animated -->
</div><!-- .content -->




<script type="text/javascript">
    $(document).ready(function() {
        $('#bootstrap-data-table-export').DataTable();
    });
</script>

<script>
    function adminBlockOrUnblock(user_id,value) {
        $.ajax({
            url: "{{ route('admin-block-unblock') }}",
            type: 'POST',

            data: {
                "_token": "{{ csrf_token() }}",
                blocked_by_admin: value,
                user_id: user_id
            },
            success: function(response) {
                console.log(response.success);
                    if (response.success==true) {
                        toastr.success('Status Changed Successfully');
                        setInterval(function(){
                            location.reload();
                        }, 2000);
                    } else {
                        toastr.error('Failed');
                    }
            },
        });

    }
</script>




@endsection