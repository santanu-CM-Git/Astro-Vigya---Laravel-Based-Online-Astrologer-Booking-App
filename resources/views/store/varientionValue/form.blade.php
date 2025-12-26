<div class="row form-group">
    <div class="col col-md-3"><label for="selectSm" class=" form-control-label">Variation Type <small style="color: red;">*</small></label></div>
    <div class="col-12 col-md-9">
        <select name="variationType" id="selectSm" class="form-control-sm form-control">
           
            <option value="" {{ old('variationType', isset($variationtype) && $data->variation_type_id === null ? 'selected' : '') }}>-- select status --</option>
            @foreach($variationTYpes as $variationtype)
            <option value="{{ $variationtype->id }}" {{ old('variationType', isset($data) && $data->variation_type_id == $variationtype->id ? 'selected' : '') }}>{{ $variationtype->name }}</option>
            @endforeach

        </select>
        <span class="error" id="variationType"></span>
    </div>
</div>

<div class="row form-group">
    <div class="col col-md-3"><label for="text-input" class=" form-control-label">Value <small style="color: red;">*</small></label></div>
    <div class="col-12 col-md-9"><input type="text" id="attribute" name="attribute" class="form-control" value="{{ old('attribute', isset($data->attribute) ? $data->attribute : '') }}">
        <span class="error" id="attribute"></span>
    </div>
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

<input type="submit" name="submit" value="Submit" class="btn btn-primary">