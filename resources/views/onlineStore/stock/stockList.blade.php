@extends('adminLayout.adminHeader')
@section('admin-page')

<?php
$baseurl =  url('/');
?>

<div class="breadcrumbs">
    <div class="breadcrumbs-inner">
        <div class="row m-0">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Dashboard</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="#">Dashboard</a></li>
                            <li class="active">Stock Availabilty</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content">
    @if (session('success'))
    <div class="sufee-alert alert with-close alert-success alert-dismissible fade show">
        <span class="badge badge-pill badge-success">Success</span>
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @elseif(session('error'))
    <div class="sufee-alert alert with-close alert-danger alert-dismissible fade show">
        <span class="badge badge-pill badge-danger">Error</span>
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-8">
                                <strong class="card-title">Product Stock Managment</strong>
                            </div>
                            <div class="col-4">
                                <form method="GET" action="{{url('search-stock')}}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-5">
                                            <input type="text" class="form-control" placeholder="Searches" name="search" required>
                                        </div>
                                        <input type="submit" class="btn btn-primary" value="Search" style="border-radius: 5px;">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="table-stats order-table ov-h">
                        <table class="table ">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th class="avatar">Minimum Stock Value  </th>
                                    <th>Status</th>
                                    <th style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($stockCount > 0)
                                @foreach($stockList as $key => $stock)
                                <tr>
                                    <td class="serial">{{$key +1}}</td>
                                    <td>{{$stock->stock_availability}}</td>
                                    <td>
                                        @if($stock->status == '1')
                                        <span class="btn btn-success">Active</span>
                                        @else
                                        <span class="btn btn-danger" style="background-color: red;">Inactive</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="ti-user"></span> <a href="{{url($baseurl.'/admin/online-store/edit-stock/'.$stock->id)}}" style="color: #09aeff;">Edit</a>&nbsp; &nbsp;&nbsp;
                                    </td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="10" class="text-center">
                                        <h1 style="text-align:center;color:red">No records found.</h1>
                                    </td>
                                </tr>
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
        return confirm('Are you sure you want to delete this color ?');
    }
</script>



@endsection