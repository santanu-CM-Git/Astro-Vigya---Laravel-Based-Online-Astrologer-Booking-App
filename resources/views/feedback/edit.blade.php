@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Edit</strong> Address proof
                    </div>
                    <div class="card-body card-block">
                        <form action="{{route('feedback.update',$data->id)}}" method="POST" enctype="multipart/form-data" class="form-horizontal" onsubmit="return validateForm()">
                            @csrf
                            @method('PUT')
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label">Feedback name <small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="feedback" name="feedback" value="{{$data->feedback_name}}" placeholder="Address proof name" class="form-control">
                                    <span class="error" id="address_proof_name_error"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="selectSm" class=" form-control-label">Status <small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9">
                                    <select name="status" id="selectSm" class="form-control-sm form-control">
                                        <option value="">-- select status --</option>
                                        <option value="1" {{$data->status == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{$data->status == '0' ? 'selected' : '' }}>Inactive</option>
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



@endsection