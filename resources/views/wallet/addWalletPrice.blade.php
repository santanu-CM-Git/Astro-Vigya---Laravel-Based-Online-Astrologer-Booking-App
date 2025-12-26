@extends('adminLayout.adminHeader')
@section('admin-page')


<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Add </strong> Package-price
                    </div>
                    <div class="card-body card-block">
                        <form action="{{route('recharge.package.submit')}}" method="post" enctype="multipart/form-data" class="form-horizontal" onsubmit="return validateForm()">
                            @csrf
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label">Price<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-2"><input type="text" id="package_price" name="package_price" placeholder="Package price" class="form-control">
                                    <span class="error" id="specialization_name_error"></span>
                                    @if($errors->has('package_price'))
                                    <span class="error" style="color: red;">{{ $errors->first('package_price') }}</span>
                                    @endif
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
        var status = document.getElementById('selectSm').value;

        // Clear previous errors
        document.getElementById('specialization_name_error').innerText = '';
        document.getElementById('status_error').innerText = '';

        // Puja Name validation
        if (specialization_name.trim() === '') {
            isValid = false;
            document.getElementById('specialization_name_error').innerText = 'Price is required.';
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