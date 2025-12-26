@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4><strong>Edit Variant</strong></h4>
                    </div>
                    <div class="card-body">

                        {{-- Display Product Information --}}
                        <div class="mb-4">
                            <h5>Product: <strong>{{ $product->storeProduct->name }}</strong></h5>
                        </div>

                        {{-- Edit Variant Form --}}
                        <form action="{{ route('varient.update', ['id' => $product->id]) }}" method="POST">
                            @csrf
                            @method('PUT')

                            {{-- Hidden Inputs --}}
                            <input type="hidden" name="product_id" value="{{ $product->store_products_id }}">
                            <input type="hidden" name="productVariation_id" value="{{ $product->id }}">
                            @php
                                $selectedAttributes = json_decode($product->variation_attributes, true) ?? [];
                            @endphp

                            {{-- Variation Attributes --}}
                            @foreach ($category_types->storeVariationTypes as $variationType)
                                <div class="form-group">
                                    <label for="variation_{{ $variationType->id }}">{{ $variationType->name }}</label>
                                    <select 
                                        name="variation_attributes[]" 
                                        id="variation_{{ $variationType->id }}" 
                                        class="form-control" 
                                        required>
                                        <option value="" disabled>-- Select {{ $variationType->name }} --</option>
                                        @foreach ($variationType->storeVariationAttributes as $attribute)
                                            <option value="{{ $attribute->id }}" 
                                                {{ in_array($attribute->id, $selectedAttributes) ? 'selected' : '' }}>
                                                {{ $attribute->attribute }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endforeach

                            {{-- Price --}}
                            <div class="form-group">
                                <label for="price" class="form-control-label">Variant Price</label>
                                <input 
                                    type="number" 
                                    id="price" 
                                    name="price" 
                                    placeholder="Enter Variant Price" 
                                    class="form-control" 
                                    value="{{ (int) $product->price }}" 
                                    required>
                            </div>

                            {{-- Stock --}}
                            <div class="form-group">
                                <!--<label for="stock" class="form-control-label">Stock</label>-->
                                <input 
                                    type="hidden"
                                    value="0"
                                    id="stock" 
                                    name="stock" 
                                    placeholder="Enter Stock Quantity" 
                                    class="form-control" 
                                    value="{{ $product->stock }}" 
                                    required>
                            </div>

                            {{-- Submit --}}
                            <div class="form-group">
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-save"></i> Update Variant
                                </button>
                                <a href="{{ route('store-product.edit',['store_product'=>$product->id]) }}" class="btn btn-secondary">
                                    <i class="fa fa-arrow-left"></i> Back to Products
                                </a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
