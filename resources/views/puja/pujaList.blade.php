@extends('adminLayout.adminHeader')
@section('admin-page')


<div class="content">
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Puja Table</strong>&nbsp;&nbsp;
                        <a href="{{ route('remedies.create') }}" class="btn btn-success" style="border-radius: 9px;">Add <i class="fa-solid fa-circle-plus"></i> </a>&nbsp;&nbsp;&nbsp;&nbsp;
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th class="avatar">Puja Image</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Min Price (₹)</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($data) > 0)
                                @foreach($data as $key => $puja)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>
                                        <div class="round-img">
                                            @php
                                                $images = $puja->images[0];
                                            @endphp
                                            <img class="rounded-circle" src="{{ $images }}" alt="" style="height:78px;max-width:66px">                                                    
                                            
                                        </div>
                                    </td>
                                    <td>{{$puja->name}}</td>
                                    <td>{!! $puja->description !!}</td>
                                    
                                    
                                    <td>{{$puja->min_amount}}</td>
                                    <td>
                                        @if($puja->status == '1')
                                        <span class="badge badge-success">Active</span>
                                        @else
                                        <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                    <a href="{{ route('remedies.show', $puja->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-eye" aria-hidden="true"></i> View</a>&nbsp; &nbsp;
                                    <a href="{{ route('remedies.edit',$puja->id) }}" class="btn btn-sm btn-outline-secondary"><i class="fa fa-edit" aria-hidden="true"></i> Edit</a>&nbsp; &nbsp;
                                    <a href="{{ route('remedies.dates.upcoming',$puja->id) }}" class="btn btn-sm btn-outline-success"> <i class="fa fa-calendar" aria-hidden="true"></i> Dates</a>&nbsp; &nbsp;
                                      
                                    
                                    <form action="{{ route('remedies.destroy', $puja->id) }}" method="POST" style="display:inline;" onsubmit="return confirmDelete()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fa fa-trash-o"></i> Delete
                                        </button>
                                    </form>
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