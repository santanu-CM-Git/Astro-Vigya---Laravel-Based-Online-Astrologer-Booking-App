@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">
                <div class="card-header">
                        <strong class="card-title">Government proof List</strong>&nbsp;&nbsp;
                        <a href="{{route('add.govt.proof')}}" class="btn btn-success" style="border-radius: 9px;">Add <i class="fa-solid fa-circle-plus"></i> </a>&nbsp;&nbsp;&nbsp;&nbsp;
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                <th class="serial">#</th>
                                    <th class="avatar">Government Id</th>
                                    <th>Status</th>
                                    <th style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($govermentCount > 0)
                                @foreach($govermentProofList as $key =>$govt)
                                <tr>
                                    <td class="serial">{{$key+1}}</td>
                                    <td>{{$govt->govt_proof_name}}</td>
                                    <td>
                                        @if($govt->status == '1')
                                        <span class="badge badge-success">Active</span>
                                        @else
                                        <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;" >
                                        <a href="{{route('edit.govt.proof',$govt->id)}}" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i> Edit</a>&nbsp; &nbsp;&nbsp;
                                        <a href="{{route('delete.govt.proof',$govt->id)}}" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete()"><i class="fa fa-trash-o"></i> Delete</a>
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
        return confirm('Are you sure you want to delete this Govt. Proof ?');
    }
</script>


<script type="text/javascript">
    $(document).ready(function() {
        $('#bootstrap-data-table-export').DataTable();
    });
</script>

@endsection