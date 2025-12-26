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
                            <li><a href="#">Online-Store</a></li>
                            <li class="active">Categories-List</li>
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

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Category List</strong> &nbsp;&nbsp;
                        <a href="{{url($baseurl.'/'.'admin/online-store/add-category')}}" class="btn btn-success">Add <i class="fa-solid fa-circle-plus"></i> </a>&nbsp;&nbsp;&nbsp;&nbsp;
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th>Image</th>
                                    <th>Category Name</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($categoryCount > 0)
                                @foreach($categoryList as $key => $category)
                                <tr>
                                    <td class="serial">{{$key+1}}</td>
                                    <td class="avatar">
                                        <div class="round-img">
                                            <a href="#"><img class="rounded-circle" src="{{asset('storage/onlinestore/category/'.$category->category_img)}}" alt="category-image" style="height:78px;max-width:66px"></a>
                                        </div>
                                    </td>
                                    <td>{{$category->category_name}}</td>
                                    <!-- <td>{{$category->description}}</td> -->
                                    <td>
                                        <span class="short-description">{{ substr($category->description, 0, 20) }}</span>
                                        <span class="dots">...</span>
                                        <span class="full-description" style="display:none;">{{ $category->description }}</span>
                                        <button class="badge badge-pill badge-primary" onclick="toggleDescription({{ $key }})">Read More</button>
                                    </td>
                                    <td>
                                        @if($category->status == '1')
                                        <span class="btn btn-success">Active</span>
                                        @else
                                        <span class="btn btn-danger" style="background-color: red;">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                         <a href="{{url($baseurl.'/admin/online-store/edit-category/'.$category->id)}}" style="color: #09aeff;"><i class="fa-solid fa-pen-to-square"></i>edit</a>&nbsp; &nbsp;&nbsp;
                                        <a href="{{url($baseurl.'/delete-category/'.$category->id)}}" style="color: #ff0909" onclick="return confirmDelete()"><i class="fa-solid fa-trash"></i> delete</a>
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
        return confirm('Are you sure you want to delete this category ?');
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

<script type="text/javascript">
    $(document).ready(function() {
        $('#bootstrap-data-table-export').DataTable();
    });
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