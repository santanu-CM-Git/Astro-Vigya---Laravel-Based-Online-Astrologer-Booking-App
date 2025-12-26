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
                            <li class="active">add-Category</li>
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
                        <strong>Add </strong> Category
                    </div>
                    <div class="card-body card-block">
                        <form action="{{url('add-category')}}" method="post" enctype="multipart/form-data" class="form-horizontal" onsubmit="return validateForm()" id="pujaForm">
                            @csrf
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label">Category Name<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-3"><input type="text" id="category_name" name="category_name" placeholder="Category name" class="form-control">
                                    <span class="error" id="category_name_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label">Description<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9">
                                    <textarea id="description" name="description" class="form-control"></textarea>
                                    <script>
                                        CKEDITOR.replace('description');
                                    </script>
                                    <span class="error" id="description_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="selectSm" class=" form-control-label">Status<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-2">
                                    <select name="status" id="selectSm" class="form-control-sm form-control">
                                        <option value="">-- select status --</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    <span class="error" id="status_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="category_img" class="form-control-label">Upload Image<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-3">
                                    <input type="file" id="category_img" name="category_img" class="form-control-file">
                                    <img id="imagePreview" style="display: none; max-width: 200px; height: auto;" alt="Image Preview"><br>
                                    <span class="error" id="category_img_error"></span>
                                </div>
                            </div><br>
                            <input type="submit" name="submit" value="Submit" class="btn btn-primary">
                            <button type="button" class="btn btn-danger" onclick="resetForm()">Reset</button>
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
    function validateForm() {
        var isValid = true;

        var category_name = document.getElementById('category_name').value;
        var description = document.getElementById('description').value;
        var category_img = document.getElementById('category_img').value;
        var status = document.getElementById('selectSm').value;

        // Clear previous errors
        document.getElementById('category_name_error').innerText = '';
        document.getElementById('description_error').innerText = '';
        document.getElementById('status_error').innerText = '';
        document.getElementById('category_img_error').innerText = '';

        // Category Name validation
        if (category_name.trim() === '') {
            isValid = false;
            document.getElementById('category_name_error').innerText = 'Category name is required.';
        }

        // Category Description validation
        if (description.trim() === '') {
            isValid = false;
            document.getElementById('description_error').innerText = 'Category description is required.';
        }

        // Status validation
        if (status === '') {
            isValid = false;
            document.getElementById('status_error').innerText = 'Please select a status.';
        }

        // Category Image validation
        if (category_img === '') {
            isValid = false;
            document.getElementById('category_img_error').innerText = 'Please upload an image.';
        }

        return isValid;
    }

    function resetForm() {
        document.getElementById('pujaForm').reset();
        var errorElements = document.getElementsByClassName('error');
        for (var i = 0; i < errorElements.length; i++) {
            errorElements[i].innerText = '';
        }
    }
</script>

<script>
    document.getElementById('category_img').addEventListener('change', function(event) {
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
</script>



@endsection