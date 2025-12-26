@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Add </strong> Puja
                    </div>
                    <div class="card-body card-block">
                        <form id="pujaForm" action="{{route('remedies.store')}}" method="post" enctype="multipart/form-data">
                            @csrf


                            <div class="row form-group">
                                <div class="col-3 col-md-6">
                                    <label for="name" class="form-control-label">Puja Name<small style="color: red;">*</small> </label>
                                    <input type="text" id="name" name="name" placeholder="name" class="form-control">
                                    <span class="error" id="puja_name_error"></span>
                                </div>
                                <div class="col-3 col-md-6">
                                    <label for="min_amount" class="form-control-label">Min. Price<small style="color: red;">*</small></label>
                                    <input type="text" id="min_amount" name="min_amount" placeholder="Min. Cost" class="form-control" onkeypress="return allowOnlyNumbers(event)">
                                    <span class="error" id="puja_price_error"></span>
                                </div>
                                
                            </div>





                            <div class="row form-group">
                                <div class="col-12 col-md-12">
                                    <label for="description" class="form-control-label">Puja Description <small style="color: red;">*</small></label>

                                    <textarea name="description" id="description" rows="4" placeholder="description...." class="form-control"></textarea>
                                    
                                    <span class="error" id="description_error"></span>
                                </div>
                            </div><br>


                            <div class="row form-group">
                                <div class="col-12 col-md-12">
                                    <label for="about" class="form-control-label">About <small style="color: red;">*</small></label>

                                    <textarea name="about" id="about" rows="4" placeholder="description...." class="form-control"></textarea>
                                    
                                    <span class="error" id="about"></span>
                                </div>
                            </div><br>


                            <div class="row form-group">
                                <div class="col-12 col-md-12">
                                    <label for="benefits" class="form-control-label">Benefits <small style="color: red;">*</small></label>

                                    <textarea name="benefits" id="benefits" rows="4" placeholder="benefits...." class="form-control"></textarea>
                                    {{-- <script>
                                        CKEDITOR.replace('benefits');
                                    </script> --}}
                                    <span class="error" id="benefits"></span>
                                </div>
                            </div><br>
                            
                            
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="selectSm" class="form-control-label">Status<small style="color: red;">*</small></label></div>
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
                                <div class="col col-md-3"><label for="puja_image" class="form-control-label">Upload Images<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9">
                                    <input type="file" id="puja_image" name="puja_image[]" class="form-control-file" multiple>
                                    <span class="error" id="puja_image_error"></span>
                                </div>
                            </div>
                            

                            <input type="submit" name="Submit" value="Submit" class="btn btn-primary">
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
        var pujaPrice = document.getElementById('puja_price').value;
        var pujaTitle = document.getElementById('puja_title').value;
        var pujaDescription = document.getElementById('puja_description').value;
        var pujaImage = document.getElementById('puja_image').value;
        var status = document.getElementById('selectSm').value;

        // Clear previous errors
        document.getElementById('puja_name_error').innerText = '';
        document.getElementById('puja_price_error').innerText = '';
        document.getElementById('puja_title_error').innerText = '';
        document.getElementById('puja_description_error').innerText = '';
        document.getElementById('status_error').innerText = '';
        document.getElementById('puja_image_error').innerText = '';

        // Puja Name validation
        if (pujaName.trim() === '') {
            isValid = false;
            document.getElementById('puja_name_error').innerText = 'Puja name is required.';
        }

        // Puja Price validation
        if (pujaPrice.trim() === '') {
            isValid = false;
            document.getElementById('puja_price_error').innerText = 'Puja price is required.';
        } else if (isNaN(pujaPrice) || Number(pujaPrice) <= 0) {
            isValid = false;
            document.getElementById('puja_price_error').innerText = 'Puja price must be a positive number.';
        }

        // Puja Title validation
        if (pujaTitle.trim() === '') {
            isValid = false;
            document.getElementById('puja_title_error').innerText = 'Puja title is required.';
        }

        // Puja Description validation
        if (pujaDescription.trim() === '') {
            isValid = false;
            document.getElementById('puja_description_error').innerText = 'Puja description is required.';
        }

        // Status validation
        if (status === '') {
            isValid = false;
            document.getElementById('status_error').innerText = 'Please select a status.';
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
    document.getElementById('puja_price').addEventListener('keydown', function(e) {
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

<script>
    document.getElementById('masterCheckbox').addEventListener('change', function() {
        var checkboxes = document.getElementsByClassName('switch switch-3d switch-primary mr-3');
        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = this.checked;
        }
    });
</script>

<script src="https://cdn.tiny.cloud/1/cqewn3fvh44inswaf84upqjbm1nizvgrsqolf9ny0qpskknv/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    // Initialize TinyMCE on the textarea
    document.addEventListener('DOMContentLoaded', function() {
        tinymce.init({
            selector: '#puja_description1', // Target the textarea by its ID
            menubar: false, // Hide the menubar for simplicity
            plugins: 'lists link image code', // Enable necessary plugins
            toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent | link image', // Define toolbar options
            branding: false // Remove the TinyMCE branding
        });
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

<script type="text/javascript">bkLib.onDomLoaded(nicEditors.allTextAreas);</script>
@endsection