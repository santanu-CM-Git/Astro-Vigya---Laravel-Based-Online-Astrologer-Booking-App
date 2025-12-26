@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Product List</strong> &nbsp;&nbsp;
                        <a href="{{ route('store-product.create') }}" class="btn btn-success" style="border-radius: 6px;">Add <i class="fa-solid fa-circle-plus"></i> </a>&nbsp;&nbsp;&nbsp;&nbsp;
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @if (count($data))
                                    @foreach ($data as $val)
                                    
                                        <tr>
                                            <td><img src="{{ $val->images[0] ?? ''}}" width="250px" height="110px"></td>
                                            <td>{{ $val->name ?? '' }}</td>
                                            <td>{{ $val->storeCategory->name ?? ''}}</td>
                                            <td>{{ $val->price ?? 0 }}</td>
                                            <td>
                                                <span class="badge badge-{{ ($val->status==1) ? 'success' : 'danger' }}">{{ ($val->status==1) ? 'Active' : 'Inactive' }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('store-product.edit',$val->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i> Edit</a>
                                                <form action="{{ route('store-product.destroy', $val->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this category?');">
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