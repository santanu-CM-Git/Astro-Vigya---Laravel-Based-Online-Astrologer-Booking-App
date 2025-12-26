@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Order List</strong> &nbsp;&nbsp;
                        <a href="#" class="btn btn-success" style="border-radius: 6px;">Add <i class="fa-solid fa-circle-plus"></i> </a>&nbsp;&nbsp;&nbsp;&nbsp;
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Order ID</th>
                                    <th>Username</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- {{dd($data)}} --}}
                                @if (count($data))
                                    @foreach ($data as $val)
                                    
                                        <tr>
                                            <td><img src="{{ $val->storeProduct->images[0] ?? '' }}" width="250px" height="110px"></td>
                                            <td>{{ 'ASTRO-ORD-'.$val->group_id }}</td>
                                            <td>{{ $val->user->full_name ?? 'N/A' }}</td>
                                            <td>{{ $val->storeProduct->name ?? ''}}</td>
                                            <td>{{ (!empty($val->storeProductVarient)) ? $val->storeProductVarient->price : $val->storeProduct->price }}</td>
                                            <td>
                                                {{$val->qty ?? 0}}
                                            </td>
                                            <td>
                                                <a href="{{ route('order.details',['id'=>$val->id]) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-unlock-alt"></i> Details</a>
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

<!-- Scripts -->
<script type="text/javascript">
    function confirmDelete() {
        return confirm('Are you sure you want to delete this Languages ?');
    }
</script>


<script type="text/javascript">
    $(document).ready(function() {
        $('#bootstrap-data-table-export').DataTable();
    });
</script>

@endsection