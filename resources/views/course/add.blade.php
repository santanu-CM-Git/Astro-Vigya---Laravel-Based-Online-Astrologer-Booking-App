@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Add </strong> Course
                    </div>
                    <div class="card-body card-block">
                        <form action="{{route('course.store')}}" method="post" enctype="multipart/form-data" class="form-horizontal" onsubmit="return validateForm()">
                            @csrf
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label">Course Name <small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="course_name" name="course_name" class="form-control">
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label">Thumbnail <small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9"><input type="file" id="thumbnail" name="thumbnail" class="form-control">
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label">Video Link<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="video_link" name="video_link" class="form-control">
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col col-md-3"><label for="selectSm" class=" form-control-label">Status <small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9">
                                    <select name="status" id="selectSm" class="form-control-sm form-control">
                                        <option value="" selected>-- select status --</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <input type="submit" name="submit" value="Submit" class="btn btn-primary">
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

        var address_name = document.getElementById('address_proof_name').value;
        var status = document.getElementById('selectSm').value;

        // Clear previous errors
        document.getElementById('address_proof_name_error').innerText = '';
        document.getElementById('status_error').innerText = '';

        // Address Name validation
        if (address_name.trim() === '') {
            isValid = false;
            document.getElementById('address_proof_name_error').innerText = 'Address proof is required.';
        }

        // Status validation
        if (status === '') {
            isValid = false;
            document.getElementById('status_error').innerText = 'Please select a status.';
        }

        return isValid;
    }
</script>


@endsection