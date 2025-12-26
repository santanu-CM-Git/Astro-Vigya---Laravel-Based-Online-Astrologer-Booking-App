@extends('adminLayout.adminHeader')
@section('admin-page')


<div class="content">
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-lg-12">
                <div class="card">
                    
                    <div class="card-header">
                        <strong class="card-title">Package Price List</strong> &nbsp;&nbsp;&nbsp;&nbsp;
                        <a href="{{route('recharge.package.add')}}" class="btn btn-success" style="border-radius: 6px;">Add <i class="fa-solid fa-circle-plus"></i> </a>
                    </div>

                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th class="avatar">Package Price (₹)</th>
                                    <th>Status</th>
                                    <th style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(!empty($getPackagePrice))
                                @foreach($getPackagePrice as $key => $package)
                                <tr>
                                    <td class="serial">{{$key +1}}</td>
                                    <td>₹ {{$package->package_price ?? 0}}</td>
                                    <td>
                                        @if($package->status == '1')
                                        <span class="badge badge-success">Active</span>
                                        @else
                                        <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                         <a href="{{route('recharge.package.edit',$package->id)}}" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i> Edit</a>&nbsp; &nbsp;&nbsp;
                                        <a href="{{route('recharge.package.delete',$package->id)}}" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete()"><i class="fa fa-trash-o"></i> Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                                @endif

                            </tbody>
                        </table>
                    </div> <!-- /.table-stats -->
                </div>
            </div>

        </div>

    </div>
</div>

<script type="text/javascript">
    function confirmDelete() {
        return confirm('Are you sure you want to delete this price ?');
    }
</script>



@endsection