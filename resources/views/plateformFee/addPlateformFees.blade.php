@extends('adminLayout.adminHeader')
@section('admin-page')


<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        Platform fees
                    </div>
                    <div class="card-body card-block">
                        <form action="{{route('platform.fees.submit')}}" method="post" enctype="multipart/form-data" class="form-horizontal" onsubmit="return validateForm()">
                            @csrf
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label">Free Miniutes (per User)<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-3"><input type="text" id="free_session_min"  name="free_session_min" value="{{ $free_minute ?? 0 }}" placeholder="Free Miniutes" class="form-control numberInput">
                                    <span class="error" id="free_session_min_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class="form-control-label"> Platform change (%)<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-3"><input type="text" id="platform_fees" name="platform_fees" value="{{ $platform_fees ?? 0 }}" placeholder=" Platform change" class="form-control numberInput">
                                    <span class="error" id="platform_fees_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class="form-control-label"> GST (%)<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-3"><input type="text" id="gst" name="gst" value="{{ $gst ?? 0 }}" placeholder=" Platform change" class="form-control numberInput">
                                    <span class="error" id="gst_error"></span>
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class="form-control-label"> Minimum Withdrawal Amount <small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-3"><input type="text" id="minimum_withdrawal_amount" name="minimum_withdrawal_amount" value="{{ $minimum_withdrawal_amount ?? 0 }}" placeholder="" class="form-control numberInput">
                                    <span class="error" id="minimum_withdrawal_amount_error"></span>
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