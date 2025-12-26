@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <strong>Product Details</strong>
                        @if ($data->is_varient==1 && ($hasVariationTypes===true)) 
                        <a href="{{ route('add.varient', ['id' => $id]) }}" class="btn btn-success" style="border-radius: 6px;">
                            Add Variant <i class="fa-solid fa-circle-plus"></i>
                        </a>
                        @endif
                    </div>
                    <div class="card-body card-block">
                        {{-- Product Update Form --}}
                        <form action="{{ route('store-product.update', ['store_product' => $data->id]) }}" method="post" enctype="multipart/form-data" class="form-horizontal">
                            @csrf
                            @method('PUT')
                            @include('store.product.form')
                        </form>
                        
                        {{-- Variants Section --}}
                        @if ($data->is_varient==1) 
                        <div class="mt-4">
                            <h5>Product Variants</h5>
                            <table class="table table-bordered table-hover mt-3">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Attributes</th>
                                        <th>Price</th>
                                        {{-- <th>Stock</th>--}}
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data->storeVariations as $variant)
                                        <tr>
                                            {{-- Variant ID --}}
                                            <td>{{ $variant->id }}</td>
                                            
                                            {{-- Attributes --}}
                                            <td>
                                                @foreach (json_decode($variant->variation_attributes, true) as $attributeId)
                                                    @php
                                                        $attribute = \App\Models\Store\StoreVariationAttributes::find($attributeId);
                                                    @endphp
                                                    @if ($attribute)
                                                        {{ $attribute->attribute }} ({{ $attribute->storeVariationType->name }})
                                                    @endif
                                                @endforeach
                                            </td>

                                            {{-- Price --}}
                                            <td>{{ $variant->price }}</td>

                                            {{-- Stock 
                                            <td>{{ $variant->stock }}</td>--}}

                                            {{-- Actions --}}
                                            <td>
                                                <a href="{{ route('variant.edit', ['id' => $variant->id]) }}" class="btn btn-primary btn-sm">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                {{-- <form action="{{ route('variant.delete', ['id' => $variant->id]) }}" method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this variant?')">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </button>
                                                </form> --}}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif
                        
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
