@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Edit </strong> Specialization
                    </div>
                    <div class="card-body card-block">
                        <form action="{{route('update.specialization',$specialization->id)}}" method="post" enctype="multipart/form-data" class="form-horizontal"  onsubmit="return validateForm()">
                            @csrf
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label">Specialization Name<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="specialization_name" name="specializations_name" value="{{$specialization->specializations_name}}" placeholder="Specialization name" class="form-control">
                                <span class="error" id="specialization_name_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="selectSm" class=" form-control-label">Status<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9">
                                    <select name="status" id="selectSm" class="form-control-sm form-control">
                                        <option value="">-- select status --</option>
                                        <option value="1" {{ $specialization->status == '1' ? 'selected' : '' }} >Active</option>
                                        <option value="0" {{ $specialization->status == '0' ? 'selected' : '' }}>Inactive</option> 
                                    </select>
                                    <span class="error" id="status_error"></span>
                                </div>
                            </div>
                            <input type="submit" name="submit" value="Update" class="btn btn-warning">
                            <!-- <button type="button" class="btn btn-danger">Reset</button> -->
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

        var specialization_name = document.getElementById('specialization_name').value;
        var status = document.getElementById('selectSm').value;

        // Clear previous errors
        document.getElementById('specialization_name_error').innerText = '';
        document.getElementById('status_error').innerText = '';

        // Puja Name validation
        if (specialization_name.trim() === '') {
            isValid = false;
            document.getElementById('specialization_name_error').innerText = 'Specialization name is required.';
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