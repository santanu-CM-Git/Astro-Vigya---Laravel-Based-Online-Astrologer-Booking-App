@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Edit</strong> Goverment proof
                    </div>
                    <div class="card-body card-block">
                        <form action="{{route('update.govt.proof',$govermentProof->id)}}" method="post" enctype="multipart/form-data" class="form-horizontal"  onsubmit="return validateForm()">
                            @csrf
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label">Goverment Proof Name <small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="govt_proof_name" name="govt_proof_name" value="{{$govermentProof->govt_proof_name}}" placeholder="Goverment proof name" class="form-control">
                                <span class="error" id="govt_proof_name_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="selectSm" class=" form-control-label">Status <small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9">
                                    <select name="status" id="selectSm" class="form-control-sm form-control">
                                        <option value="">-- select status --</option>
                                        <option value="1" {{$govermentProof->status == '1' ? 'selected' : ''}}>Active</option>
                                        <option value="0" {{$govermentProof->status == '0' ? 'selected' : ''}}>Inactive</option>
                                    </select>
                                    <span class="error" id="status_error"></span>
                                </div>
                            </div>
                            <input type="submit" name="submit" value="Update" class="btn btn-warning">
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

        // Clear previous errors
        document.getElementById('govt_proof_name_error').innerText = '';
        document.getElementById('status_error').innerText = '';

        // Puja Name validation
        if (govt_name.trim() === '') {
            isValid = false;
            document.getElementById('govt_proof_name_error').innerText = 'Goverment proof is required.';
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