@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Edit</strong> Course
                    </div>
                    <div class="card-body card-block">
                        <form action="{{route('course.update',['course'=>$course->id])}}" method="post" enctype="multipart/form-data" class="form-horizontal" onsubmit="return validateForm()">
                            @csrf
                            @method('PUT')
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label">Course Name <small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="course_name" name="course_name" value="{{$course->course_name}}" class="form-control">
                                    <span class="error" id="category_name"></span>
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label">Thumbnail <small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9"><input type="file" id="thumbnail" name="thumbnail" class="form-control">
                                    <span class="error" id="thumbnail"></span>
                                </div>
                                @if (isset($course->thumbnail) && $course->thumbnail!='')
                                    <img src="{{ asset('storage/course/'.$course->thumbnail) }}" width="100px" height="100px"/>
                                @endif
                            </div>

                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class=" form-control-label">Video Link<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="video_link" name="video_link" value="{{$course->video_link}}" class="form-control">
                                    <span class="error" id="video_link"></span>
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col col-md-3"><label for="selectSm" class=" form-control-label">Status <small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9">
                                    <select name="status" id="selectSm" class="form-control-sm form-control">
                                        <option value="">-- select status --</option>
                                        <option value="1" {{$course->status == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{$course->status == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    <span class="error" id="status"></span>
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