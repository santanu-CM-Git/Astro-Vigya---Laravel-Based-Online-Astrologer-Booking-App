@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Update </strong>Exprience Year
                    </div>
                    <div class="card-body card-block">
                        <form action="{{ route('update.year-of-exprience',$yoe->id) }}" method="post" enctype="multipart/form-data" class="form-horizontal" onsubmit="return validateForm()">
                            @csrf
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class="form-control-label">Exprience Year<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="course_name" name="expriences_years" value="{{$yoe->expriences_years}}" placeholder="Year of exprience" class="form-control">
                                    <span class="error" id="course_name_error"></span>
                                </div>
                            </div>
                            
                            
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="selectSm" class="form-control-label">Status<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9">
                                    <select name="status" id="selectSm" class="form-control-sm form-control">
                                        <option value="" selected>-- select status --</option>
                                        <option value="1" {{$yoe->status === '1' ? 'selected' : ''}}>Active</option>
                                        <option value="0" {{$yoe->status === '0' ? 'selected' : ''}}>Inactive</option>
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

       
        var course_name = document.getElementById('course_name').value;
        var status = document.getElementById('selectSm').value;

        // Clear previous errors
       
        document.getElementById('course_name_error').innerText = '';
        document.getElementById('status_error').innerText = '';

        if (course_name.trim() === '') {
            isValid = false;
            document.getElementById('course_name_error').innerText = 'Exprience year is required.';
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