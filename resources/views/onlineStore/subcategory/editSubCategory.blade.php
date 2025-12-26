@extends('adminLayout.adminHeader')
@section('admin-page')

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
                            <li class="active">Update-Product</li>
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
    @endif
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Update </strong> Product
                    </div>
                    <div class="card-body card-block">
                        <form action="{{url('update-sub-category',$subCategory->id)}}" method="post" enctype="multipart/form-data" class="form-horizontal" onsubmit="return validateForm()" id="sub_category_form">
                            @csrf
                            <div class="row form-group">
                                <div class="col-2 col-md-2">
                                    <label for="text-input" class=" form-control-label">Specification <small style="color: red;">*</small></label>
                                    <select class="form-control" name="specification" id="specification" onChange="filter()">
                                        <option value="" selected>-- select specification --</option>
                                        <option value="gemstones" {{$subCategory->specification == 'gemstones' ? 'selected' : ''}}>Gemstones </option>
                                        <option value="jewelry" {{$subCategory->specification == 'jewelry' ? 'selected' : ''}}>Jewelry </option>
                                    </select>
                                    <span class="error" id="specification_error"></span>
                                </div>
                                <div class="col-2 col-md-2">
                                    <label for="text-input" class=" form-control-label">Category Name <small style="color: red;">*</small></label>
                                    <select name="category_name" id="category_name" class="form-control">
                                        <option value="" selected>-- select category name --</option>
                                        @foreach($category as $category)
                                        <option value="{{$category->id}}" {{$subCategory->store_category_id == $category->id ? 'selected' : ''}}>{{$category->category_name}}</option>
                                        @endforeach
                                    </select>
                                    <span class="error" id="category_name_error"></span>
                                </div>
                                <div class="col-2 col-md-2">
                                    <label for="text-input" class=" form-control-label">Product Name <small style="color: red;">*</small></label>
                                    <input type="text" id="product_name" name="product_name" value="{{$subCategory->product_name}}" placeholder="Product name" class="form-control">
                                    <span class="error" id="product_name_error"></span>
                                </div>
                                <div class="col-2 col-md-2">
                                    <label for="text-input" class=" form-control-label">Metal Type <small style="color: red;">*</small></label>
                                    <select id="metal_type" name="metal_type" class="form-control">
                                        <option value="" selected>-- select metal type --</option>
                                        @foreach($metal_type as $metal_type)
                                        <option value="{{$metal_type->product_metal_name}}" {{$subCategory->metal_type == $metal_type->product_metal_name ? 'selected' : ''}}>{{$metal_type->product_metal_name}}</option>
                                        @endforeach
                                    </select>
                                    <span class="error" id="metal_type_error"></span>
                                </div>
                                <div class="col-2 col-md-2">
                                    <label for="text-input" class=" form-control-label">Measurment <small style="color: red;">*</small></label>
                                    <select id="measurements" name="measurements" class="form-control">
                                        <option value="" selected>-- select measurements --</option>
                                        @foreach($measurements as $measurements)
                                        <option value="{{$measurements->product_measurements_name}}" {{$subCategory->measurements == $measurements->product_measurements_name ? 'selected' : ''}}>{{$measurements->product_measurements_name}}</option>
                                        @endforeach
                                    </select>
                                    <span class="error" id="measurements_error"></span>
                                </div>
                                <div class="col-2 col-md-2">
                                    <label for="text-input" class=" form-control-label">Weight <small style="color: red;">*</small></label>
                                    <input type="text" id="wight" name="weight" value="{{$subCategory->weight}}" placeholder="Weight" class="form-control">
                                    <span class="error" id="weight_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">

                                <div class="col-2 col-md-2">
                                    <label for="text-input" class=" form-control-label">Origin <small style="color: red;">*</small></label>
                                    <input type="text" id="origin" name="origin" value="{{$subCategory->origin}}" placeholder="Origin" class="form-control">
                                    <span class="error" id="origin_error"></span>
                                </div>
                                <div class="col-2 col-md-2">
                                    <label for="text-input" class=" form-control-label">Original Price <small style="color: red;">*</small></label>
                                    <input type="text" id="original_price" name="original_price" value="{{$subCategory->original_price}}" placeholder="Original price" class="form-control" onkeypress="return allowOnlyNumbers(event)">
                                    <span class="error" id="original_price_error"></span>
                                </div>
                                <div class="col-2 col-md-2">
                                    <label for="text-input" class=" form-control-label">Purchase Price <small style="color: red;">*</small></label>
                                    <input type="text" id="purches_price" name="purches_price" value="{{$subCategory->purches_price}}" placeholder="Purches price" class="form-control" onkeypress="return allowOnlyNumbers(event)">
                                    <span class="error" id="purches_price_error"></span>
                                </div>
                                <div class="col-2 col-md-2">
                                    <label for="text-input" class=" form-control-label">Sell Price <small style="color: red;">*</small></label>
                                    <input type="text" id="sell_price" name="sell_price" value="{{$subCategory->sell_price}}" placeholder="Sell price" class="form-control" onkeypress="return allowOnlyNumbers(event)">
                                    <span class="error" id="sell_price_error"></span>
                                </div>
                                <div class="col-2 col-md-2">
                                    <label for="text-input" class=" form-control-label">Discount (%) </label>
                                    <input type="text" id="discount" name="discount" value="{{$subCategory->discount}}" placeholder="Discount" class="form-control" onkeypress="return allowOnlyNumbers(event)">
                                    <span class="error" id="discount_error"></span>
                                </div>
                                <div class="col-2 col-md-2">
                                    <label for="text-input" class=" form-control-label">Stock Availability <small style="color: red;">*</small></label>
                                    <input type="text" id="stock_availability" name="stock_availability" value="{{$subCategory->stock_availability}}" placeholder="Stock availability" class="form-control" onkeypress="return allowOnlyNumbers(event)">
                                    <span class="error" id="stock_availability_error"></span>

                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col-2 col-md-2" id="inputContainer" style="display: none;">
                                    <label for="text-input" class=" form-control-label">Carat <small style="color: red;">*</small></label>
                                    <input type="text" id="carat" name="carat" value="{{$subCategory->carat}}" placeholder="Carat" class="form-control">
                                    <span class="error" id="carat_error"></span>
                                </div>
                                <div class="col-2 col-md-2" id="inputContainer1" style="display: none;">
                                    <label for="text-input" class=" form-control-label">Clarity <small style="color: red;">*</small></label>
                                    <input type="text" id="clarity" name="clarity" value="{{$subCategory->clarity}}" placeholder="clarity" class="form-control">
                                    <span class="error" id="clarity_error"></span>
                                </div>
                                <div class="col-2 col-md-2" id="inputContainer2" style="display: none;">
                                    <label for="text-input" class=" form-control-label">Color <small style="color: red;">*</small></label>
                                    <select name="color" id="collection" class="form-control">
                                        <option value="" selected>-- select color --</option>
                                        @foreach($color as $colors)
                                        <option value="{{$colors->collection_name}}" {{$subCategory->color == $colors->collection_name ? 'selected' : ''}}>{{$colors->collection_name}}</option>
                                        @endforeach
                                    </select>
                                    <span class="error" id="collection_error"></span>
                                </div>
                                <div class="col-2 col-md-2" id="inputContainer3" style="display: none;">
                                    <label for="text-input" class=" form-control-label">Cut <small style="color: red;">*</small></label>
                                    <input type="text" id="cut" name="cut" value="{{$subCategory->cut}}" placeholder="Cut" class="form-control">
                                    <span class="error" id="cut_error"></span>
                                </div>
                            </div><br>
                            <div class="row form-group">
                                <div class="col col-md-3">
                                    <label for="puja_description" class="form-control-label">Puja Name <small style="color: red;">*</small></label>
                                </div>
                                <div class="col-12 col-md-9 ">
                                    <input type="checkbox" id="masterCheckbox"> Select All <br>
                                    @foreach($pujaName as $pujaName)
                                    <input type="checkbox" name="puja_name[]" value="{{$pujaName->puja_name}}" id="month" class="switch switch-3d switch-primary mr-3"
                                        {{ in_array($pujaName->puja_name, $all_puja_name) ? 'checked' : '' }}>
                                    &nbsp;{{$pujaName->puja_name}} &nbsp;
                                    @endforeach
                                    <br>
                                    @if($errors->has('puja_name'))
                                    <span class="error" style="color: red;">{{ $errors->first('puja_name') }}</span>
                                    @endif
                                </div>
                            </div><br>

                            <div class="row form-group">
                                <div class="col-6 col-md-6">
                                    <label for="text-input" class=" form-control-label">Description <small style="color: red;">*</small></label>

                                    <textarea id="description" name="description" class="form-control">{{$subCategory->description}}</textarea>
                                    <script>
                                        CKEDITOR.replace('description');
                                    </script>
                                    <span class="error" id="description_error"></span>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="text-input" class=" form-control-label">Benefits <small style="color: red;">*</small></label>


                                    <textarea id="benefits_description" name="benefits_description" class="form-control">{{$subCategory->benefits_description}}</textarea>
                                    <script>
                                        CKEDITOR.replace('benefits_description');
                                    </script>
                                    <span class="error" id="benefits_description_error"></span>
                                </div>
                            </div><br>
                            <div class="row form-group">

                            </div><br>

                            <div class="row form-group">
                                <div class="col-2 col-md-2">
                                    <label for="selectSm" class=" form-control-label">Status <small style="color: red;">*</small></label>
                                    <select name="status" id="selectSm" class=" form-control">
                                        <option value="">-- select status --</option>
                                        <option value="1" {{$subCategory->status == '1' ? 'selected' : ''}}>Active</option>
                                        <option value="0" {{$subCategory->status == '0' ? 'selected' : ''}}>Inactive</option>
                                    </select>
                                    <span class="error" id="status_error"></span>
                                </div>
                                <div class="col-2 col-md-2"></div>
                                <div class="col-3 col-md-3">
                                    <label for="hallmark_img" class="form-control-label">Hallmark Document <small style="color: red;">*</small></label>
                                    <input type="file" id="hallmark_img" name="hallmark_img" class="form-control-file">
                                    <img id="hallmark" style="display: none; max-width: 200px; height: auto;" alt="hallmark"><br>
                                    <!-- <span class="error" id="hallmark_img_error"></span> -->
                                    <div class="round-img">
                                        <img src="{{asset('storage/onlinestore/subcategory/hallmark/'.$subCategory->hallmark_img)}}" alt="product-image" style="height:87px;max-width:112px;margin-top: 16px;">
                                    </div>
                                </div>
                            </div><br><br>

                            <div class="row form-group">
                                <div class="col-4 col-md-4">
                                    <label for="product_img" class="form-control-label">Upload Image 1 <small style="color: red;">*</small></label>

                                    <input type="file" id="product_img" name="product_img" class="form-control-file">
                                    <img id="imagePreview" style="display: none; max-width: 200px; height: auto;" alt="Image Preview"><br>
                                    <!-- <span class="error" id="product_img_error"></span> -->
                                    <div class="round-img">
                                        <img src="{{asset('storage/onlinestore/subcategory/'.$subCategory->product_img)}}" alt="product-image" style="height:87px;max-width:112px;margin-top: 16px;">
                                    </div>
                                </div>
                                <div class="col-4 col-md-4">
                                    <label for="product_img_one" class="form-control-label">Upload Image 2 </label>
                                    <input type="file" id="product_img_one" name="product_img_one" class="form-control-file">
                                    <img id="imagePreviewOne" style="display: none; max-width: 200px; height: auto;" alt="Image Preview"><br>
                                    <div class="round-img">
                                        <img src="{{asset('storage/onlinestore/subcategory/'.$subCategory->product_img_one)}}" alt="product-image" style="height:87px;max-width:112px;margin-top: 16px;">
                                    </div>
                                </div>
                                <div class="col-4 col-md-4">
                                    <label for="product_img_two" class="form-control-label">Upload Image 3 </label>
                                    <input type="file" id="product_img_two" name="product_img_two" class="form-control-file">
                                    <img id="imagePreviewTwo" style="display: none; max-width: 200px; height: auto;" alt="Image Preview"><br>
                                    <div class="round-img">
                                        <img src="{{asset('storage/onlinestore/subcategory/'.$subCategory->product_img_two)}}" alt="product-image" style="height:87px;max-width:112px;margin-top: 16px;">
                                    </div>
                                </div>
                            </div><br>

                            <input type="submit" name="submit" value="Update" class="btn btn-warning">
                            <button type="button" class="btn btn-danger" onclick="return resetForm()">Reset</button>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>


</div><!-- .animated -->
<style>
    .error {
        color: red;
        font-size: 0.9em;
    }
</style>

<script>
    function filter() {
        var specification = document.getElementById('specification').value;
        var inputContainer = document.getElementById("inputContainer");
        var inputContainer1 = document.getElementById("inputContainer1");
        var inputContainer2 = document.getElementById("inputContainer2");
        var inputContainer3 = document.getElementById("inputContainer3");

        if (specification === 'gemstones') {
            inputContainer.style.display = "block";
            inputContainer1.style.display = "block";
            inputContainer2.style.display = "block";
            inputContainer3.style.display = "block";
        } else if (specification === "jewelry") {
            inputContainer.style.display = "none";
            inputContainer1.style.display = "none";
            inputContainer2.style.display = "none";
            inputContainer3.style.display = "none";
        }
    }

    function validateForm() {
        var isValid = true;

        var category_name = document.getElementById('category_name').value;
        var product_name = document.getElementById('product_name').value;
        var carat = document.getElementById('carat').value;
        var wight = document.getElementById('wight').value;
        var origin = document.getElementById('origin').value;
        var collection = document.getElementById('collection').value;
        var original_price = document.getElementById('original_price').value;
        var purches_price = document.getElementById('purches_price').value;
        var sell_price = document.getElementById('sell_price').value;
        var description = document.getElementById('description').value;
        var status = document.getElementById('selectSm').value;

        var specification = document.getElementById('specification').value;
        var clarity = document.getElementById('clarity').value;
        var metal_type = document.getElementById('metal_type').value;
        // var hallmark_img = document.getElementById('hallmark_img').value;
        // var product_img = document.getElementById('product_img').value;
        var measurements = document.getElementById('measurements').value;
        var cut = document.getElementById('cut').value;
        var benefits_description = document.getElementById('benefits_description').value;
        var stock_availability = document.getElementById('stock_availability').value;

        // Clear previous errors
        document.getElementById('category_name_error').innerText = '';
        document.getElementById('product_name_error').innerText = '';
        document.getElementById('carat_error').innerText = '';
        document.getElementById('weight_error').innerText = '';
        document.getElementById('origin_error').innerText = '';
        document.getElementById('collection_error').innerText = '';
        document.getElementById('original_price_error').innerText = '';
        document.getElementById('purches_price_error').innerText = '';
        document.getElementById('sell_price_error').innerText = '';
        document.getElementById('description_error').innerText = '';
        document.getElementById('status_error').innerText = '';

        document.getElementById('specification_error').innerText = '';
        document.getElementById('clarity_error').innerText = '';
        document.getElementById('metal_type_error').innerText = '';
        //document.getElementById('hallmark_img_error').innerText = '';
        // document.getElementById('product_img_error').innerText = '';
        document.getElementById('measurements_error').innerText = '';
        document.getElementById('cut_error').innerText = '';
        document.getElementById('benefits_description_error').innerText = '';
        document.getElementById('stock_availability_error').innerText = '';


        // Category Name validation
        if (specification.trim() === '') {
            isValid = false;
            document.getElementById('specification_error').innerText = 'Specification is required.';
        }

        // Category Name validation
        if (clarity.trim() === '' && specification === 'gemstones') {
            isValid = false;

            document.getElementById('clarity_error').innerText = 'Clarity is required.';
        }

        // Category Name validation
        if (metal_type.trim() === '') {
            isValid = false;
            document.getElementById('metal_type_error').innerText = 'Metal type is required.';
        }

        // Category Name validation
        if (measurements.trim() === '') {
            isValid = false;
            document.getElementById('measurements_error').innerText = 'Measurements is required.';
        }

        // Puja Image validation
        // if (hallmark_img === '') {
        //     isValid = false;
        //     document.getElementById('hallmark_img_error').innerText = 'Hallmark document upload an image.';
        // }

        // Puja Image validation
        // if (product_img === '') {
        //     isValid = false;
        //     document.getElementById('product_img_error').innerText = ' upload an image.';
        // }

        if (cut.trim() === '' && specification === 'gemstones') {
            isValid = false;
            document.getElementById('cut_error').innerText = 'Cut is required.';
        }

        if (benefits_description.trim() === '') {
            isValid = false;
            document.getElementById('benefits_description_error').innerText = 'Benefits is required.';
        }


        // Category Name validation
        if (category_name.trim() === '') {
            isValid = false;
            document.getElementById('category_name_error').innerText = 'Category name is required.';
        }

        // Product Name validation
        if (product_name.trim() === '') {
            isValid = false;
            document.getElementById('product_name_error').innerText = 'Product name is required.';
        }

        // Carat validation
        if (carat.trim() === '' && specification === 'gemstones') {
            isValid = false;

            document.getElementById('carat_error').innerText = 'Carat is required.';
        }

        // Carat validation
        if (wight.trim() === '') {
            isValid = false;
            document.getElementById('weight_error').innerText = 'Weight is required.';
        }

        // Origin validation
        if (origin.trim() === '') {
            isValid = false;
            document.getElementById('origin_error').innerText = 'Origin is required.';
        }

        // Origin validation
        if (collection.trim() === '' && specification === 'gemstones') {
            isValid = false;

            document.getElementById('collection_error').innerText = 'Color is required.';
        }

        // Original Price validation
        if (original_price.trim() === '') {
            isValid = false;
            document.getElementById('original_price_error').innerText = 'Original price is required.';
        }

        // Purches Price validation
        if (purches_price.trim() === '') {
            isValid = false;
            document.getElementById('purches_price_error').innerText = 'Purches price is required.';
        }

        // Purches Price validation
        if (sell_price.trim() === '') {
            isValid = false;
            document.getElementById('sell_price_error').innerText = 'Sell price is required.';
        }

        // Description validation
        if (description.trim() === '') {
            isValid = false;
            document.getElementById('description_error').innerText = 'Description is required.';
        }

        // Status validation
        if (status === '') {
            isValid = false;
            document.getElementById('status_error').innerText = 'Please select a status.';
        }

        if (stock_availability === '') {
            isValid = false;
            document.getElementById('stock_availability_error').innerText = 'Stock availability is required.';
        }

        return isValid;
    }

    function resetForm() {
        document.getElementById('sub_category_form').reset();
        var errorElements = document.getElementsByClassName('error');
        for (var i = 0; i < errorElements.length; i++) {
            errorElements[i].innerText = '';
        }
    }
</script>

<script>
    document.getElementById('product_img').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('imagePreview');
                img.src = e.target.result;
                img.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
    document.getElementById('product_img_one').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('imagePreviewOne');
                img.src = e.target.result;
                img.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
    document.getElementById('product_img_two').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('imagePreviewTwo');
                img.src = e.target.result;
                img.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
    document.getElementById('hallmark_img').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('hallmark');
                img.src = e.target.result;
                img.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
</script>

<script>
    document.getElementById('masterCheckbox').addEventListener('change', function() {
        var checkboxes = document.getElementsByClassName('switch switch-3d switch-primary mr-3');
        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = this.checked;
        }
    });
</script>

<script>
    function allowOnlyNumbers(event) {
        var keyCode = event.keyCode || event.which;
        if ((keyCode < 48 || keyCode > 57) && keyCode !== 8) {
            return false;
        }
        return true;
    }
</script>



@endsection