@extends('adminLayout.adminHeader')
@section('admin-page')
<?php 
//   print($horoscope);
//   exit();
?>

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
                            <li><a href="#">Horoscope</a></li>
                            <li class="active">Update-Horoscope</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content">
    @if($errors->any())
    <div class="sufee-alert alert with-close alert-danger alert-dismissible fade show">
        <span class="badge badge-pill badge-danger">Error</span>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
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
                        <strong>Update </strong> Horoscope
                    </div>
                    <div class="card-body card-block">
                        <form id="pujaForm" action="{{url('update-horoscope',$horoscope->id)}}" method="post" enctype="multipart/form-data" class="form-horizontal" onsubmit="return validateForm()">
                            @csrf
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label">Horoscope Name <small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="govt_proof_name" name="horoscope_name" value="{{$horoscope->horoscope_name}}"  placeholder="Horoscope name" class="form-control">
                                    <span class="error" id="govt_proof_name_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="selectSm" class=" form-control-label">Status <small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9">
                                    <select name="status" id="selectSm" class="form-control-sm form-control">
                                        <option value="">-- select status --</option>
                                        <option value="1" {{$horoscope->status == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{$horoscope->status == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    <span class="error" id="status_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="category_img" class="form-control-label">Upload Image<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9">
                                    <input type="file" id="category_img" name="image" class="form-control-file"><br>
                                    <img id="imagePreview" style="display: none; max-width: 200px; height: auto;" alt="Image Preview"><br>
                                    <span class="error" id="category_img_error"></span>
                                    @if($errors->has('image'))
                                    <span class="error" style="color: red;">{{ $errors->first('image') }}</span>
                                    @endif
                                    <div class="round-img">
                                    <img src="{{asset('storage/horoscope/'.$horoscope->image)}}" alt="category-image" style="height:87px;max-width:112px;margin-top: 16px;">
                                </div>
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


</div>

<style>
    .error {
        color: red;
        font-size: 0.9em;
    }
</style>

<script>
    function validateForm() {
        var isValid = true;

        var govt_name = document.getElementById('govt_proof_name').value;
        var status = document.getElementById('selectSm').value;
        // var category_img = document.getElementById('category_img').value;

        // Clear previous errors
        document.getElementById('govt_proof_name_error').innerText = '';
        document.getElementById('status_error').innerText = '';

        // Puja Name validation
        if (govt_name.trim() === '') {
            isValid = false;
            document.getElementById('govt_proof_name_error').innerText = 'horoscope name is required.';
        }

        // Status validation
        if (status === '') {
            isValid = false;
            document.getElementById('status_error').innerText = 'Please select a status.';
        }
        // Category Image validation
        // if (category_img === '') {
        //     isValid = false;
        //     document.getElementById('category_img_error').innerText = 'Please upload an image.';
        // }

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