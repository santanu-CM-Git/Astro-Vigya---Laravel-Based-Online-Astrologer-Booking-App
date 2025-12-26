@extends('adminLayout.adminHeader')
@section('admin-page')


<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Add </strong> Astrologer
                    </div>
                    <div class="card-body card-block">
                        <form id="pujaForm" action="{{route('astrologer.submit')}}" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                            @csrf
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="puja_name" class="form-control-label">Full Name<small style="color: red;">*</small> </label></div>
                                <div class="col-12 col-md-3">
                                    <input type="text" id="puja_name" name="full_name" placeholder="Full name" class="form-control">

                                    <span class="error" id="puja_name_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="puja_name" class="form-control-label">Display Name<small style="color: red;">*</small> </label></div>
                                <div class="col-12 col-md-3">
                                    <input type="text" id="display_name" name="display_name" placeholder="Display name" class="form-control">

                                    <span class="error" id="display_name_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="puja_name" class="form-control-label">Mobile<small style="color: red;">*</small> </label></div>
                                <div class="col-12 col-md-3">
                                    <input type="text" id="mobile" name="mobile" placeholder="Mobile no" class="form-control">
                                    <span class="error" id="mobile_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="puja_name" class="form-control-label">Email<small style="color: red;">*</small> </label></div>
                                <div class="col-12 col-md-3">
                                    <input type="text" id="email" name="email" placeholder="Email id" class="form-control">

                                    <span class="error" id="email_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="puja_name" class="form-control-label">Password</label></div>
                                <div class="col-12 col-md-3">
                                    <input type="password" id="password" name="password" placeholder="Password" class="form-control">
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="selectSm" class="form-control-label">Gender<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-2">
                                    <select name="gender" id="gender" class="form-control-sm form-control">
                                        <option value="" selected>-- select gender --</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="others">Others</option>
                                    </select>
                                    <span class="error" id="gender_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="puja_price" class="form-control-label">Date of Birth<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-2">
                                    <input type="date" id="puja_price" name="dob" placeholder="DOB" class="form-control">
                                    <span class="error" id="puja_price_error"></span>
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col col-md-3"><label for="selectSm" class="form-control-label">Status<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-2">
                                    <select name="status" id="selectSm" class="form-control-sm form-control">
                                        <option value="" selected>-- select status --</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    <span class="error" id="status_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="puja_image" class="form-control-label">Upload Profile Image<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9">
                                    <input type="file" id="puja_image" name="profile_pic" class="form-control-file"><br>
                                    <img id="imagePreview" style="display: none; max-width: 200px; height: auto;" alt="Image Preview">
                                    <span class="error" id="puja_image_error"></span>
                                </div>
                            <br>
                            </div>

                            <input type="submit" name="Submit" value="Submit" class="btn btn-primary">&nbsp;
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

        var pujaName = document.getElementById('puja_name').value;
        var displayName = document.getElementById('display_name').value;
        var mobile = document.getElementById('mobile').value;
        var email = document.getElementById('email').value;
        var gender = document.getElementById('gender').value;
        var pujaImage = document.getElementById('puja_image').value;
        var status = document.getElementById('selectSm').value;
        var puja_price = document.getElementById('puja_price').value;

        // Clear previous errors
        document.getElementById('puja_name_error').innerText = '';
        document.getElementById('display_name_error').innerText = '';
        document.getElementById('mobile_error').innerText = '';
        document.getElementById('email_error').innerText = '';
        document.getElementById('gender_error').innerText = '';
        document.getElementById('status_error').innerText = '';
        document.getElementById('puja_image_error').innerText = '';
        document.getElementById('puja_price_error').innerText = '';

        // Puja Name validation
        if (pujaName.trim() === '') {
            isValid = false;
            document.getElementById('puja_name_error').innerText = 'Full name is required.';
        }

        // Display Name validation
        if (displayName.trim() === '') {
            isValid = false;
            document.getElementById('display_name_error').innerText = 'Display name is required.';
        }

        // Mobile validation
        if (mobile.trim() === '') {
            isValid = false;
            document.getElementById('mobile_error').innerText = 'Mobile is required.';
        }

        if (mobile.length > 10) {
            alert("Mobile number should not exceed 10 digits.");
            event.preventDefault();
        }

        // Email id validation
        if (email.trim() === '') {
            isValid = false;
            document.getElementById('email_error').innerText = 'Email id is required.';
        }

        // Gender validation
        if (gender === '') {
            isValid = false;
            document.getElementById('gender_error').innerText = 'Please select a gender.';
        }

        // Status validation
        if (status === '') {
            isValid = false;
            document.getElementById('status_error').innerText = 'Please select a status.';
        }

        // Status validation
        if (puja_price === '') {
            isValid = false;
            document.getElementById('puja_price_error').innerText = 'Date of birth is required.';
        }

        // Puja Image validation
        if (pujaImage === '') {
            isValid = false;
            document.getElementById('puja_image_error').innerText = 'Please upload an image.';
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
    document.getElementById('mobile').addEventListener('keydown', function(e) {
        // Allow: backspace, delete, tab, escape, enter, period, and control keys like Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
        if (
            [46, 8, 9, 27, 13].indexOf(e.keyCode) !== -1 ||
            // Allow: Ctrl/cmd+A
            (e.keyCode === 65 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: Ctrl/cmd+C
            (e.keyCode === 67 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: Ctrl/cmd+V
            (e.keyCode === 86 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: Ctrl/cmd+X
            (e.keyCode === 88 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: home, end, left, right
            (e.keyCode >= 35 && e.keyCode <= 39)
        ) {
            // let it happen, don't do anything
            return;
        }
        // Ensure that it is a number and stop the keypress
        if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
            e.preventDefault();
        }
    });
</script>

<script>
    document.getElementById('puja_image').addEventListener('change', function(event) {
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