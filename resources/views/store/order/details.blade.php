@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="breadcrumbs">
    <div class="breadcrumbs-inner">
        <div class="row m-0">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Order Summary</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="#">Order</a></li>
                            <li><a href="#">Order Details</a></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="animated fadeIn">

        <div class="row">

            <div class="col-xs-6 col-sm-6">
                <div class="card">
                    <div class="card-header">
                       <small> Product</small>
                    </div>
                    <div class="card-body card-block">
                        {{-- {{ $data }} --}}
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><img src="{{ $data->storeProduct->images[0] }}" height="100px" width="75px"/></td>
                                    <td>{{ $data->storeProduct->name ?? '' }}</td>
                                    <td>{{ $data->price ?? 0 }}</td>
                                    <td>{{ $data->qty ?? 0 }}</td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>

            

            <div class="col-xs-6 col-sm-6">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Shipping Address</strong>
                    </div>
                    <div class="card-body">
                        <div>
                            <strong>Name :</strong> {{ $data->orders[0]->shippingAddress->name }}
                            <strong>Mobile :</strong> {{ $data->orders[0]->shippingAddress->mobile }}
                        </div>
                        <div>
                            <strong>Delivery Address :</strong> {{ $data->orders[0]->shippingAddress->flat_no .' '.$data->orders[0]->shippingAddress->area .' '. $data->orders[0]->shippingAddress->state
                                .' '. $data->orders[0]->shippingAddress->city .' '. $data->orders[0]->shippingAddress->pincode
                            }}
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Payment Details</strong>
                    </div>
                    <div class="card-body">
                        
                        <div>
                            <strong>Total Amount : </strong> {{ $data->orders[0]->total_amount }} <br>
                            <strong>GST Amount : </strong> {{ $data->orders[0]->gst_amount }} <br>
                            <strong>Shipping Cost : </strong> {{ $data->orders[0]->shipping_cost }} <br>
                            <strong>Payment Method : </strong> {{ $data->orders[0]->payment_method }} <br>
                            <strong>Payment Status : </strong> {{ $data->orders[0]->payment_status }} <br>
                            <strong>Order ID : </strong> {{ $data->orders[0]->payment_gateway_order_id }} <br>
                            <strong>Transaction : </strong> {{ $data->orders[0]->transaction_id }}

                        </div>
                    </div>
                </div>

                

            </div>

            <div class="col-xs-6 col-sm-6">
                <div class="card">
                    <div class="card-header">
                       <small> User</small>
                    </div>
                    <div class="card-body card-block">
                        <div class="card-body card-block">
                            {{-- {{ $data }} --}}
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone No</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- {{ $data->user }} --}}
                                    <tr>
                                        <td><img src="{{ $data->user->profile_pic }}" height="100px" width="75px"/></td>
                                        <td>{{ $data->user->name }}</td>
                                        <td>{{ $data->user->email }}</td>
                                        <td>{{ $data->user->mobile }}</td>
                                    </tr>
                                </tbody>
                            </table>
    
                        </div>
                    </div>
                </div>
            </div>

        </div>


    </div><!-- .animated -->
</div><!-- .content -->
<div class="clearfix"></div>

@endsection