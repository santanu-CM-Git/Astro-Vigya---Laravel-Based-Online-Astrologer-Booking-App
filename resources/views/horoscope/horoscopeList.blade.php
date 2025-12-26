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
                            <li><a href="#">Horoscope</a></li>
                            <li class="active">Horoscope List</li>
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
    @elseif($errors->any())
    <div class="sufee-alert alert with-close alert-danger alert-dismissible fade show">
        <span class="badge badge-pill badge-danger">Error</span>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif
    <div class="animated fadeIn">
        <div class="row">

            <div class="col-md-12">
                <div class="card">

                    <div class="card-header">
                        <strong class="card-title">Horoscope List</strong>&nbsp;&nbsp;
                        <a href="{{url($baseurl.'/'.'admin/horoscope/add-horoscope')}}" class="btn btn-success" style="border-radius: 6px;">Add <i class="fa-solid fa-circle-plus"></i> </a>&nbsp;&nbsp;&nbsp;&nbsp;
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Horoscope Name</th>
                                    <th>Status</th>
                                    <th  style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($horoscopeCount > 0)
                                @foreach($horoscopeList as $key => $horoscope)
                                <tr>
                                    @if(!empty($horoscope->image))
                                    <td class="avatar">
                                        <div class="round-img">
                                            <a href="#"><img class="rounded-circle" src="{{asset('storage/horoscope/'.$horoscope->image)}}" alt="Profile image" style="width: 100px;height: 100px;"></a>
                                        </div>
                                    </td>
                                    @else
                                    <td>
                                        <div class="round-img">
                                            <a href="#"><img class="rounded-circle" src="" alt="Profile image" style="width: 100px;height: 100px;"></a>
                                        </div>
                                    </td>
                                    @endif

                                    @if(!empty($horoscope->horoscope_name))
                                    <td>{{$horoscope->horoscope_name}}</td>
                                    @else
                                    <td>N/A</td>
                                    @endif

                                    <td>
                                        @if($horoscope->status == '1')
                                        <span class="badge badge-success" style="background-color: green;">Active</span>
                                        @else
                                        <span class="badge badge-danger" style="background-color: red;">Inactive</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="{{url('admin/horoscope/update-horoscope',$horoscope->id)}}" style="color: #09aeff;"><i class="fa-solid fa-pen-to-square"></i>  Edit</a>&nbsp;&nbsp;
                                        <a href="{{url($baseurl.'/delete-horoscope/'.$horoscope->id)}}" style="color: #ff0909" onclick="return confirmDelete()"><i class="fa-solid fa-trash"></i> Delete</a>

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

<!-- Scripts -->
<script type="text/javascript">
    function confirmDelete() {
        return confirm('Are you sure you want to delete this course ?');
    }
</script>



<script src="{{asset('assets/js/lib/data-table/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/dataTables.bootstrap.min.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/buttons.bootstrap.min.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/jszip.min.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/vfs_fonts.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/buttons.html5.min.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/buttons.print.min.js')}}"></script>
<script src="{{asset('assets/js/lib/data-table/buttons.colVis.min.js')}}"></script>
<script src="{{asset('assets/js/init/datatables-init.js')}}"></script>
<link rel="stylesheet" href="{{asset('assets/css/lib/datatable/dataTables.bootstrap.min.css')}}">

@endsection