@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Feedback List</strong> &nbsp;&nbsp;
                        <a href="{{ route('feedback.create') }}" class="btn btn-success" style="border-radius: 6px;">Add <i class="fa-solid fa-circle-plus"></i> </a>&nbsp;&nbsp;&nbsp;&nbsp;
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                <th class="serial">#</th>
                                    <th>Feedback Name</th>
                                    <th>Status</th>
                                    <th style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($data) > 0)
                                @foreach($data as $key => $string)
                                <tr>
                                    <td class="serial">{{$key+1}}</td>
                                    <td>{{$string->feedback_name}}</td>
                                    <td>
                                        @if($string->status == '1')
                                        <span class="badge badge-success">Active</span>
                                        @else
                                        <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="{{ route('feedback.edit',$string->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i> Edit</a>&nbsp; &nbsp;&nbsp;
                                        
                                        <a href="{{ route('feedback.destroy',$string->id) }}" class="btn btn-sm btn-outline-danger"
                                            onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this?')) document.getElementById('delete-form-{{ $string->id }}').submit();">
                                            <i class="fa fa-trash-o"></i> Delete
                                         </a>
                                         <form id="delete-form-{{ $string->id }}" action="{{ route('feedback.destroy',$string->id) }}" method="POST">
                                             @csrf
                                             @method('DELETE')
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