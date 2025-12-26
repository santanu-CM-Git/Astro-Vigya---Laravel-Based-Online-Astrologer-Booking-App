@extends('adminLayout.adminHeader')
@section('admin-page')


<div class="content">
    @if (session('success'))
    <div class="sufee-alert alert with-close alert-success alert-dismissible fade show">

        <span class="badge badge-pill badge-success">Success</span>
        {{ session('success') }}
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
                        <strong>Update </strong> Astrologer
                    </div>
                    <div class="card-body card-block">
                        <form id="pujaForm" action="{{route('astrologer.update',[$astrologerDetails->id])}}" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                            @csrf
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="puja_name" class="form-control-label">Full Name<small style="color: red;">*</small> </label></div>
                                <div class="col-12 col-md-3">
                                    <input type="text" id="puja_name" name="full_name" value="{{$astrologerDetails->full_name ?? ''}}" placeholder="Full name" class="form-control" readonly>
                                   
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="puja_name" class="form-control-label">Display Name<small style="color: red;">*</small> </label></div>
                                <div class="col-12 col-md-3">
                                    <input type="text" id="display_name" name="display_name" value="{{$astrologerDetails->display_name ?? ''}}" placeholder="Display name" class="form-control" readonly>

                                    
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="puja_name" class="form-control-label">Mobile<small style="color: red;">*</small> </label></div>
                                <div class="col-12 col-md-3">
                                    <input type="text" id="mobile" name="mobile" placeholder="Mobile no" value="{{$astrologerDetails->mobile ?? ''}}" class="form-control" readonly>
                                    
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="puja_name" class="form-control-label">Email<small style="color: red;">*</small> </label></div>
                                <div class="col-12 col-md-3">
                                    <input type="text" id="email" name="email" placeholder="Email id" value="{{$astrologerDetails->email ?? ''}}" class="form-control" readonly>

                                   
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col col-md-3"><label for="selectSm" class="form-control-label">Gender<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-2">
                                    <select name="gender" id="gender" class="form-control-sm form-control" readonly>
                                        <option value="">-- select gender --</option>
                                        <option value="male" {{$astrologerDetails->gender === 'male' ? 'selected' : ''}}>Male</option>
                                        <option value="female" {{$astrologerDetails->gender === 'female' ? 'selected' : ''}}>Female</option>
                                        <option value="others" {{$astrologerDetails->gender === 'others' ? 'selected' : ''}}>Others</option>
                                    </select>
                                   
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="puja_price" class="form-control-label">Date of Birth<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-2">
                                    <input type="date" id="puja_price" name="dob" placeholder="DOB" value="{{$astrologerDetails->dob ?? ''}}" class="form-control" readonly>
                                    
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col col-md-3"><label for="puja_image" class="form-control-label">Upload Profile Image<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-3">
                                    <div class="round-img">
                                        <img src="{{asset('storage/astrologer/'.$astrologerDetails->profile_pic)}}" alt="category-image" style="height:87px;max-width:112px;margin-top: 16px;">
                                    </div>
                                </div>
                            </div><br>

                            <div class="row form-group">
                                <div class="col col-md-3"><label for="puja_price" class="form-control-label">Plate Form Fees (%)<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-2">
                                    <input type="text" id="plateform_fees" name="plateform_fees" placeholder="Plate Form Fees" value="{{$astrologerDetails->plateform_fees->plateform_fees ?? 0}}" class="form-control">
                                    <span class="error" id="plateform_fees_error"></span>
                                </div>
                            </div>

                            <input type="submit" name="Submit" value="Update" class="btn btn-warning">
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

        var plateform_fees = document.getElementById('plateform_fees').value;
       
        document.getElementById('plateform_fees_error').innerText = '';

        
        // Status validation
        if (plateform_fees === '') {
            isValid = false;
            document.getElementById('plateform_fees_error').innerText = 'Plateform fees is required.';
        }

        return isValid;
    }


</script>

@endsection