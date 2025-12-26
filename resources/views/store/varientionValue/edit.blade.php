@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Edit </strong> Attributes
                    </div>
                    <div class="card-body card-block">

                        <form action="{{route('store-variation-attributes.update',['store_variation_attribute'=>$data->id])}}" method="post" enctype="multipart/form-data" class="form-horizontal" onsubmit="return validateForm()">
                            @csrf
                            @method('PUT')
                            @include('store.varientionValue.form')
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