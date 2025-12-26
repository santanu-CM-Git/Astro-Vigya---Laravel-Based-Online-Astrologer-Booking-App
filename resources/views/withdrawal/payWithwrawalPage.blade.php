@extends('adminLayout.adminHeader')
@section('admin-page')

<?php
$baseurl = Request::path();
$parts = explode('/', $baseurl);
$withdrawal_id = end($parts);

$baseurl = url('/');
?>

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
                            <li class="active">Payment Amount</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <i class="fa-solid fa-money-bill-1-wave"></i> <strong>Payment</strong>
                    </div>
                    <div class="card-body card-block">
                        <form id="paymentForm" enctype="multipart/form-data" class="form-horizontal">
                            @csrf
                            <div class="row form-group">
                                <div class="col col-md-3">
                                    <label for="text-input" class="form-control-label">Astrologer Name <small style="color: red;">*</small></label>
                                </div>
                                <div class="col-12 col-md-3">
                                    <input type="text" id="astrologerName" name="astrologerName" value="{{ $astrologerName ?? $astrologerDisplayName }}" placeholder="astrologerName" class="form-control numberInput" readonly>
                                    <span class="error" id="astrologerName"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col col-md-3">
                                    <label for="text-input" class="form-control-label">Pay withdrawal amount <small style="color: red;">*</small></label>
                                </div>
                                <div class="col-12 col-md-3">

                                    <input type="text" id="payment_amount" name="payment_amount" value="{{ $withdrawalAmount }}" placeholder="Pay withdrawal amount" class="form-control " readonly>
                                    <span class="error" id="payment_amount_error"></span>
                                </div>
                            </div>

                            <button type="button" name="submit" value="Pay Now" class="btn btn-success" onclick="payWithRazorpay()"><i class="fa-regular fa-credit-card"></i> Pay Now</button>
                            <a href="{{url($baseurl.'/'.'admin/withdrawal-list')}}" class="btn btn-danger"><i class="fa-solid fa-backward"></i> Back</a>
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

<!-- Payment Transaction -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    function payWithRazorpay() {
        var amount = document.getElementById('payment_amount').value;
        var withdrawal_id = "<?= $withdrawal_id ?>";
        var astrologerName = document.getElementById('astrologerName').value;
        console.log(amount);

        var options = {
            key: "rzp_test_GwHRJMGrMgQai7",
            amount: amount * 100, // Convert to paise
            currency: "INR",
            name: "Astro-Vigya",
            description: "Payment",
            image: "/images/logo.png",
            prefill: {
                name: astrologerName,
                email: "customer@example.com"
            },
            theme: {
                color: "#ff7529"
            },
            handler: function(response) {
                var razorpay_payment_id = response.razorpay_payment_id;
                console.log('Razorpay Payment ID:', razorpay_payment_id);
                storePaymentData(amount, razorpay_payment_id, withdrawal_id);
            }
        };

        var rzp = new Razorpay(options);
        rzp.open();
    }

    function storePaymentData(amount, razorpay_payment_id, withdrawal_id) {
        var formData = new FormData();
        formData.append('amount', amount);
        formData.append('razorpay_payment_id', razorpay_payment_id);
        formData.append('withdrawal_id', withdrawal_id);

        fetch('{{ route("razorpay.payment.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                console.log('Payment data stored successfully:', data);
                alert('Payment successful');
                toastr.success('Payment Successful!');
                window.location.href = "{{route('withdrawal.list.page')}}";
            })
            .catch(error => {
                window.location.href = "{{route('withdrawal.list.page')}}";
            });
    }
</script>

@endsection