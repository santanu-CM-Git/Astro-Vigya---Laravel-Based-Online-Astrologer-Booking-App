@extends('adminLayout.adminHeader')
@section('admin-page')

<?php
$baseurl =  url('/');

use App\Models\User\{OnlineStoreBooking, StockAvailabilityProduct, StoreSubCategory, CustomerReviewProduct};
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
                            <li class="active">Product-List</li>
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
                        <strong class="card-title">Product List</strong> &nbsp;&nbsp;
                        <a href="{{url($baseurl.'/'.'admin/online-store/add-product')}}" class="btn btn-success" style="border-radius: 5px;">Add <i class="fa-solid fa-circle-plus"></i> </a>&nbsp;&nbsp;&nbsp;&nbsp;
                        <select name="price" id="price" onChange="filter(this.value)">
                            <option>-- All Price --</option>
                            <option value="htl">High to low</option>
                            <option value="loh">Low to high</option>
                            <option value="new">Newest</option>
                        </select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <select name="stock" id="stock" onChange="filterStock()">
                            <option value="all">-- All Stock --</option>
                            <option value="in">In Stock</option>
                            <option value="low">Low Stock</option>
                            <option value="out">Out of Stock</option>
                        </select>
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="serial">#</th>
                                    <th>Producct Image</th>
                                    <th>Category Name</th>
                                    <th>Product Name</th>
                                    <th>Carat</th>
                                    <th>Weight</th>
                                    <th>Origin</th>
                                    <th>Color</th>
                                    <th>Original Price ⟨₹⟩ </th>
                                    <th>Purchase Price ⟨₹⟩ </th>
                                    <th>Sell Price ⟨₹⟩ </th>
                                    <th>Puja Name</th>
                                    <th>Stock Availability</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="table_tbody">
                                @if($subCategoryCount > 0)
                                @foreach($subCategoryList as $key => $sub)
                                @php
                                $review = number_format(CustomerReviewProduct::where('store_sub_categories_id',$sub->id)->avg('rating'),1);
                                @endphp
                                <tr>
                                    <td class="serial">{{$key+1}}</td>
                                    <td class="avatar">
                                        <div class="round-img">
                                            <a href="#"><img class="rounded-circle" src="{{asset('storage/onlinestore/subcategory/'.$sub->product_img)}}" alt="product-image" style="height:78px;max-width:66px"></a>
                                        </div>
                                        <span class="badge badge-warning">★ {{$review}}</span>
                                    </td>
                                    <td>{{$sub->store_category->category_name}} - {{$sub->carat}} Carat</td>
                                    <td>{{$sub->product_name}}</td>
                                    <td>{{$sub->carat ?? 'N/A'}}</td>
                                    <td>{{$sub->weight}}</td>
                                    <td>{{$sub->origin}}</td>
                                    <td>{{$sub->color ?? 'N/A'}}</td>
                                    <td>₹ {{$sub->original_price}}</td>
                                    <td>₹ {{$sub->purches_price}}</td>
                                    <td>₹ {{$sub->sell_price}}</td>

                                    @php
                                    $puja_name = json_decode($sub->puja_name, true);
                                    $pujaName = implode(' , ', $puja_name);
                                    @endphp
                                    <td>{{$pujaName}}</td>
                                    @php
                                    $booking_store = OnlineStoreBooking::where('store_sub_category_id',$sub->id)->count();
                                    $total_stock = ($sub->stock_availability - $booking_store);
                                    $stock = StockAvailabilityProduct::where('status','1')->value('stock_availability');
                                    $updateProduct = StoreSubCategory::where('id',$sub->id)->first();
                                    @endphp
                                    <td>{{$booking_store}} / {{$sub->stock_availability}}
                                        @if($total_stock > $stock )
                                        <?php
                                        $updateProduct->stock_status = 'in-stock';
                                        $updateProduct->update();
                                        ?>
                                        <span class="badge badge-success">In-stock</span>
                                        @elseif($booking_store === $sub->stock_availability || $booking_store > $sub->stock_availability )
                                        <?php
                                        $updateProduct->stock_status = 'out-of-stock';
                                        $updateProduct->update();
                                        ?>
                                        <span class="badge badge-danger">Out-of-stock</span>
                                        @elseif($total_stock < $stock )
                                            <?php
                                            $updateProduct->stock_status = 'low-stock';
                                            $updateProduct->update();
                                            ?>
                                            <span class="badge badge-warning"> Low stock</span>
                                            @endif

                                    </td>
                                    <td>
                                        @if($sub->status == '1')
                                        <span class="btn btn-success">Active</span>
                                        @else
                                        <span class="btn btn-danger" style="background-color: red;">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                         <a href="{{url($baseurl.'/admin/online-store/edit-product/'.$sub->id)}}" style="color: #09aeff;"><i class="fa-solid fa-pen-to-square"></i></a>&nbsp; &nbsp;&nbsp;
                                        <a href="{{url($baseurl.'/delete-sub-category/'.$sub->id)}}" style="color: #ff0909" onclick="return confirmDelete()"><i class="fa-solid fa-trash"></i></a>
                                    </td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="20" class="text-center">
                                        <h1 style="text-align:center;color:red">No records found.</h1>
                                    </td>
                                </tr>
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
        return confirm('Are you sure you want to delete this product ?');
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
    function filter(x) {
        var price = document.getElementById('price').value;
        console.log(price);

        $.ajax({
            url: "{{ route('filter.prices') }}",
            type: "POST",
            data: {
                "_token": "{{ csrf_token() }}",
                price: price,
            },
            success: function(response) {
                if (response) {
                    console.log(response);
                    $('#table_tbody').html(response);
                }

            },
        });
    }

    function filterStock() {
        var stock = document.getElementById('stock').value;
        console.log(stock);

        $.ajax({
            url: "{{ route('filter.stock') }}",
            type: "POST",
            data: {
                "_token": "{{ csrf_token() }}",
                stock: stock,
            },
            success: function(response) {
                if (response) {
                    console.log(response);
                    $('#table_tbody').html(response);
                }

            },
        });
    }
</script>

@endsection