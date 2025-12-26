@extends('adminLayout.adminHeader')
@section('admin-page')


<div class="content">
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Plateform Fees List</strong> &nbsp;&nbsp;
                        <a href="{{route('platform.fees.add')}}" class="btn btn-success" style="border-radius: 6px;">Add <i class="fa-solid fa-circle-plus"></i> </a>&nbsp;&nbsp;&nbsp;&nbsp;
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                <th class="serial">#</th>
                                    <th>Plateform Free min</th>
                                    <th>Plateform Fess percentage (%)</th>
                                    <th>Status</th>
                                    <th  style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($count > 0)
                                @foreach($getPlateFormList as $key => $plateform)
                                <tr>
                                    <td class="serial">{{$key+1}}</td>
                                    <td>{{$plateform->free_session_min}} minutes</td>
                                    <td>{{$plateform->plateform_fees}} (%)</td>
                                    <td>
                                        @if($plateform->status == '1')
                                        <span class="btn btn-success">Active</span>
                                        @else
                                        <span class="btn btn-danger" style="background-color: red;">Inactive</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="{{route('platform.fees.edit',$plateform->id)}}" style="color: #09aeff;"><i class="fa-solid fa-pen-to-square"></i> Edit</a>&nbsp; &nbsp;&nbsp;
                                        <a href="{{route('platform.fees.delete',$plateform->id)}}" style="color: #ff0909" onclick="confirmDelete()"><i class="fa-solid fa-trash"></i> Delete</a>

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
        return confirm('Are you sure you want to delete this plateform fees ?');
    }
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#bootstrap-data-table-export').DataTable();
    });
</script>

@endsection