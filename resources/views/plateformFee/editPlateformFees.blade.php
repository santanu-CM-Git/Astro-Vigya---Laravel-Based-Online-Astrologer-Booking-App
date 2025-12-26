@extends('adminLayout.adminHeader')
@section('admin-page')


<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Update </strong> platform fees
                    </div>
                    <div class="card-body card-block">
                        <form action="{{route('platform.fees.update',$plateForm->id)}}" method="post" enctype="multipart/form-data" class="form-horizontal" onsubmit="return validateForm()">
                            @csrf
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label"> Free Miniutes (per User)<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-2">
                                    <input type="text" id="specialization_name" name="free_session_min" value="{{$plateForm->free_session_min}}" placeholder="Plateform free min" class="form-control numberInput">
                                    <span class="error" id="specialization_name_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class="form-control-label"> Platform change (%)<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-2"><input type="text" id="plateform_fees" name="plateform_fees" value="{{$plateForm->plateform_fees}}" placeholder="Plateform  change"  class="form-control numberInput">
                                    <span class="error" id="plateform_fees_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="selectSm" class=" form-control-label">Status<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-2">
                                    <select name="status" id="selectSm" class="form-control-sm form-control">
                                        <option value="" >-- select status --</option>
                                        <option value="1" {{$plateForm->status === '1' ? 'selected' : ''}}>Active</option>
                                        <option value="0"  {{$plateForm->status === '0' ? 'selected' : ''}} >Inactive</option>
                                    </select>
                                    <span class="error" id="status_error"></span>
                                </div>
                            </div>
                            <input type="submit" name="submit" value="Update" class="btn btn-warning">
                            <button type="button" class="btn btn-danger">Back</button>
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
        var plateform_fees = document.getElementById('plateform_fees').value;
        var status = document.getElementById('selectSm').value;

        // Clear previous errors
        document.getElementById('specialization_name_error').innerText = '';
        document.getElementById('plateform_fees_error').innerText = '';
        document.getElementById('status_error').innerText = '';

        // Puja Name validation
        if (specialization_name.trim() === '') {
            isValid = false;
            document.getElementById('specialization_name_error').innerText = 'Plateform time is required.';
        }

        // Puja Name validation
        if (plateform_fees.trim() === '') {
            isValid = false;
            document.getElementById('plateform_fees_error').innerText = 'Plateform fees is required.';
        }

        // Status validation
        if (status === '') {
            isValid = false;
            document.getElementById('status_error').innerText = 'Please select a status.';
        }

        return isValid;
    }
</script>

<script>
    function allowOnlyNumbers(event) {
        // Get the ASCII code of the key pressed
        const charCode = (typeof event.which == "number") ? event.which : event.keyCode;

        // Allow only numbers (0-9)
        if (charCode < 48 || charCode > 57) {
            event.preventDefault();
        }
    }

    // Attach the allowOnlyNumbers function to all inputs with the class 'numberInput'
    const inputs = document.querySelectorAll('.numberInput');
    inputs.forEach(function(input) {
        input.addEventListener('keypress', allowOnlyNumbers);
    });
</script>


@endsection