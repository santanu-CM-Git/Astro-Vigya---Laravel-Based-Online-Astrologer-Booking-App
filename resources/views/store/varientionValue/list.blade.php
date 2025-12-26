@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Attributes List</strong> &nbsp;&nbsp;
                        <a href="{{ route('store-variation-attributes.create') }}" class="btn btn-success" style="border-radius: 6px;">Add <i class="fa-solid fa-circle-plus"></i> </a>&nbsp;&nbsp;&nbsp;&nbsp;
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th>Variation Type</th>
                                    <th>Attributes</th>
                                    <th>Status</th>
                                    <th style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @if (count($data))
                                    @foreach ($data as $i=>$val)
                                        <tr>
                                            <td>{{ $i+1 }}</td>
                                            <td>{{ $val->storeVariationType->name ?? '' }}</td>
                                            <td>{{ $val->attribute ?? ''}}</td>
                                            <td>
                                                <span class="badge badge-{{ ($val->status==1) ? 'success' : 'danger' }}">{{ ($val->status==1) ? 'Active' : 'Inactive' }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('store-variation-attributes.edit',$val->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i> Edit</a>
                                                <form action="{{ route('store-variation-attributes.destroy', $val->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this variation?');">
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