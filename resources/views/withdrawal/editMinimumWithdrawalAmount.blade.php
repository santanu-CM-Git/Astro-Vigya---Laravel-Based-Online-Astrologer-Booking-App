@extends('adminLayout.adminHeader')
@section('admin-page')

<div class="breadcrumbs">
    <div class="breadcrumbs-inner">
        <div class="row m-0">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Dashboard</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="#">Dashboard</a></li>
                            <li class="active">Update - Withdrawal Amount</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
                        <strong>Update </strong> Withdrawal Amount
                    </div>
                    <div class="card-body card-block">
                        <form action="{{url('update-withdrawal-amount',$editWithdrawalAmount->id)}}" method="post" enctype="multipart/form-data" class="form-horizontal" onsubmit="return validateForm()">
                            @csrf
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="text-input" class="form-control-label">Withdrawal Amount<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9"><input type="text" id="course_name" name="withdrawal_amount" value="{{$editWithdrawalAmount->withdrawal_amount}}" placeholder="Withdrawal Amount" class="form-control">
                                    <span class="error" id="course_name_error"></span>
                                </div>
                            </div>
                            
                            
                            <div class="row form-group">
                                <div class="col col-md-3"><label for="selectSm" class="form-control-label">Status<small style="color: red;">*</small></label></div>
                                <div class="col-12 col-md-9">
                                    <select name="status" id="selectSm" class="form-control-sm form-control">
                                        <option value="" selected>-- select status --</option>
                                        <option value="1" {{$editWithdrawalAmount->status === '1' ? 'selected' : ''}}>Active</option>
                                        <option value="0" {{$editWithdrawalAmount->status === '0' ? 'selected' : ''}}>Inactive</option>
                                    </select>
                                    <span class="error" id="status_error"></span>
                                </div>
                            </div>
                            
                            <input type="submit" name="submit" value="Update" class="btn btn-warning">
                            <button type="button" class="btn btn-danger">Reset</button>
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
            document.getElementById('course_name_error').innerText = 'withdrawal amount is required.';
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