@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Add </strong> Product
                    </div>
                    <div class="card-body card-block">

                        <form action="{{route('store-product.store')}}" method="post" enctype="multipart/form-data" class="form-horizontal">
                            @csrf
                            @include('store.product.form')
                        </form>

                    </div>

                </div>

            </div>
        </div>
    </div>


</div>

<style>
    .error {
        color: red;
        font-size: 0.9em;
    }
</style>


@endsection