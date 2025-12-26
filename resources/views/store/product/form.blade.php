<div class="row">
    <div class="form-group col-md-6">
        <label for="name" class="form-control-label">Product Name</label>
        <input type="text" id="name" name="name" placeholder="Enter Product Name" class="form-control" value="{{ old('name', isset($data->name) ? $data->name : '') }}" required>
    </div>

    <div class="form-group col-md-6">
        <label for="name" class="form-control-label">Origin</label>
        <input type="text" id="origin" name="origin" placeholder="Origin" class="form-control" value="{{ old('origin', isset($data->origin) ? $data->origin : '') }}" required>
    </div>

    <div class="form-group col-md-6">
        <label for="name" class="form-control-label">Category</label>
        <select id="category" class="form-control" name="category_id" required>
        <option value="">-- Select Category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ isset($data) && !empty($data->category_id) && $category->id == $data->category_id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
        </select>
    </div>
</div>


<div class="form-group">
    <label for="description" class="form-control-label">Description</label>
    <textarea id="description" name="description" placeholder="Enter Product Description" class="form-control" rows="4" required>{{ old('description', isset($data->description) ? $data->description : '') }}</textarea>
</div>
<div class="form-group">
    <label for="description" class="form-control-label">Benefit</label>
    <textarea id="benefit" name="benefit" placeholder="Enter Benefit" class="form-control" rows="4" required>{{ old('benefit', isset($data->benefit) ? $data->benefit : '') }}</textarea>
</div>
<div class="form-group">
    <label for="description" class="form-control-label">Refund</label>
    <textarea id="refund" name="refund" placeholder="Enter Refund" class="form-control" rows="4" required>{{ old('refund', isset($data->refund) ? $data->refund : '') }}</textarea>
</div>

<div class="form-group">
    <label for="price" class="form-control-label">Max Price</label>
    <input type="number" id="max_price" name="max_price" placeholder="Enter max Price" class="form-control" value="{{ old('max_price', isset($data->max_price) ? intval($data->max_price) : '') }}" required>
</div>

<div class="form-group">
    <label for="price" class="form-control-label">Base Price</label>
    <input type="number" id="price" name="price" placeholder="Enter Base Price" class="form-control" value="{{ old('price', isset($data->price) ? intval($data->price) : '') }}" required>
</div>

<div class="form-group">
    <label for="image" class="form-control-label">Product Image</label>
    <input type="file" id="images" name="images[]" class="form-control-file" multiple>
    @if (isset($data->images))
    <div>
        <h5>Images:</h5>
        <div class="row">
            @foreach($data->images as $image)
                <div class="col-md-3 mb-3">
                    <img src="{{ $image }}" alt="Puja Image" class="img-thumbnail">
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<div class="form-group">
    <label for="selectSm" class=" form-control-label">Is varient <small style="color: red;">*</small></label>
        <select name="is_varient" id="selectSm" class="form-control-sm form-control">
            <option value="" {{ old('is_varient', isset($data) && $data->is_varient === null ? 'selected' : '') }}>-- select status --</option>
            <option value="1" {{ old('is_varient', isset($data) && $data->is_varient == '1' ? 'selected' : '') }}>Yes</option>
            <option value="0" {{ old('is_varient', isset($data) && $data->is_varient == '0' ? 'selected' : '') }}>No</option>
        </select>
</div>

<div class="form-group">
    <label for="selectSm" class=" form-control-label">Status <small style="color: red;">*</small></label>
        <select name="status" id="selectSm" class="form-control-sm form-control">
            <option value="" {{ old('status', isset($data) && $data->status === null ? 'selected' : '') }}>-- select status --</option>
            <option value="1" {{ old('status', isset($data) && $data->status == '1' ? 'selected' : '') }}>Active</option>
            <option value="0" {{ old('status', isset($data) && $data->status == '0' ? 'selected' : '') }}>Inactive</option>
        </select>
</div>

<div class="form-group">
    <label for="price" class="form-control-label">SKU Code</label>
    <input type="text" id="sku" name="sku" placeholder="Enter SKU Code" class="form-control" value="{{ old('sku', isset($data->sku) ? $data->sku : '') }}" required>
</div>

<div class="form-group">
    <label for="price" class="form-control-label">HSN Code</label>
    <input type="text" id="hsn" name="hsn" placeholder="Enter HSN Code" class="form-control" value="{{ old('hsn', isset($data->hsn) ? $data->hsn : '') }}" required>
</div>

<div class="form-group">
    <label for="price" class="form-control-label">Length</label>
    <input type="number" id="length" name="length" placeholder="Enter Length" class="form-control" value="{{ old('length', isset($data->length) ? intval($data->length) : '') }}" required>
</div>

<div class="form-group">
    <label for="price" class="form-control-label">Breadth</label>
    <input type="number" id="breadth" name="breadth" placeholder="Enter Breadth" class="form-control" value="{{ old('breadth', isset($data->breadth) ? intval($data->breadth) : '') }}" required>
</div>

<div class="form-group">
    <label for="price" class="form-control-label">Height</label>
    <input type="number" id="height" name="height" placeholder="Enter Height" class="form-control" value="{{ old('height', isset($data->height) ? intval($data->height) : '') }}" required>
</div>

<div class="form-group">
    <label for="price" class="form-control-label">Weight</label>
    <input type="number" id="weight" name="weight" placeholder="Enter Weight" class="form-control" value="{{ old('weight', isset($data->price) ? intval($data->weight) : '') }}" required>
</div>


<div class="form-group">
    <button type="submit" class="btn btn-success">Submit</button>
</div>


<style>
    .form-control-file {
        margin-top: 10px;
    }
</style>

