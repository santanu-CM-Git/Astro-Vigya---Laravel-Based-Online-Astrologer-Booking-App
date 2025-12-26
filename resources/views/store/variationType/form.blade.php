<div class="row form-group">
    <div class="col col-md-3"><label for="text-input" class=" form-control-label">Variation Name <small style="color: red;">*</small></label></div>
    <div class="col-12 col-md-9"><input type="text" id="name" name="name" class="form-control" value="{{ old('name', isset($data->name) ? $data->name : '') }}">
        <span class="error" id="category_name"></span>
    </div>
</div>

<div class="row form-group">
    <div class="col col-md-3"><label for="text-input" class=" form-control-label">Variation Slug <small style="color: red;">*</small></label></div>
    <div class="col-12 col-md-9"><input type="text" id="slug" name="slug" class="form-control" value="{{ old('slug', isset($data->slug) ? $data->slug : '') }}">
        <span class="error" id="category_name"></span>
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