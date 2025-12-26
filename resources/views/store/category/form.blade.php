<div class="row form-group">
    <div class="col col-md-3"><label for="text-input" class=" form-control-label">Category Name <small style="color: red;">*</small></label></div>
    <div class="col-12 col-md-9"><input type="text" id="category_name" name="category_name" class="form-control" value="{{ old('category_name', isset($data->name) ? $data->name : '') }}">
        <span class="error" id="category_name"></span>
    </div>
</div>

<div class="row form-group">
    <div class="col col-md-3"><label for="text-input" class=" form-control-label">Image <small style="color: red;">*</small></label></div>
    <div class="col-12 col-md-9"><input type="file" id="category_image" name="category_image" class="form-control">
        <span class="error" id="category_image"></span>
    </div>
    @if (isset($data->image) && $data->image!='')
        <img src="{{ $data->image }}" width="400px" height="150px"/>
    @endif
</div>

<div class="row form-group">
    <div class="col col-md-3"><label for="selectSm" class=" form-control-label">Status <small style="color: red;">*</small></label></div>
    <div class="col-12 col-md-9">
        <select name="status" id="selectSm" class="form-control-sm form-control">
            <option value="" {{ old('status', isset($data) && $data->status === null ? 'selected' : '') }}>-- select status --</option>
            <option value="1" {{ old('status', isset($data) && $data->status == '1' ? 'selected' : '') }}>Active</option>
            <option value="0" {{ old('status', isset($data) && $data->status == '0' ? 'selected' : '') }}>Inactive</option>
        </select>
        <span class="error" id="status"></span>
    </div>
</div>

<div class="row form-group">
    <div class="col col-md-3">
        <label for="variation_types" class="form-control-label">Variation Types</label>
    </div>
    <div class="col-12 col-md-9">
        <select name="variation_types" id="variation_types" class="form-control">
            <option value="">--select--</option>
            @foreach ($variationTypes as $variationType)
                <option value="{{ $variationType->id }}" 
                    {{ in_array($variationType->id, old('variation_types', isset($data->storeVariationTypes) ? $data->storeVariationTypes->pluck('id')->toArray() : [])) ? 'selected' : '' }}>
                    {{ $variationType->name }}
                </option>
            @endforeach
        </select>
        <span class="error" id="variation_types"></span>
    </div>
</div>

<input type="submit" name="submit" value="Submit" class="btn btn-primary">