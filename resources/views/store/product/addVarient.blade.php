@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Add Variant</h4>
                    </div>
                    <div class="card-body">

                        {{-- Display Product Information --}}
                        <div class="mb-4">
                            <h5>Product: <strong>{{ $product->name }}</strong></h5>
                        </div>

                        {{-- Variant Form --}}
                        <form action="{{ route('store.variant') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            {{-- Variation Attributes --}}
                            @foreach ($category_types->storeVariationTypes as $variationType)
                                <div class="form-group">
                                    <label for="variation_{{ $variationType->id }}">{{ $variationType->name }}</label>
                                    <select name="variation_attributes[]" id="variation_{{ $variationType->id }}" class="form-control" required>
                                        <option value="" disabled selected>-- Select {{ $variationType->name }} --</option>
                                        @foreach ($variationType->storeVariationAttributes as $attribute)
                                            <option value="{{ $attribute->id }}">{{ $attribute->attribute }}</option>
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
                                    required>
                            </div>

                            {{-- Stock --}}
                            <div class="form-group">
                                <input 
                                    type="hidden" 
                                    id="stock" 
                                    name="stock"
                                    value="0"
                                    placeholder="Enter Stock Quantity" 
                                    class="form-control" 
                                    required>
                            </div>

                            {{-- Submit --}}
                            <div class="form-group">
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-plus-circle"></i> Add Variant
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
