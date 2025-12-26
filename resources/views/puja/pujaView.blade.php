@extends('adminLayout.adminHeader')

@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Puja Details</strong>
                    </div>
                    <div class="card-body">
                        <h4><strong>Name:</strong> {{ $puja->name }}</h4>
                        <p><strong>Minimum Price:</strong> Rs. {{ number_format($puja->min_amount, 2) }}</p>
                        <p><strong>Description:</strong> {!! $puja->description !!}</p>
                        <p><strong>About:</strong> {!! $puja->about !!}</p>
                        <p><strong>Benefits:</strong> {!! $puja->benefits !!}</p>
                        <p><strong>Status:</strong> {{ $puja->status ? 'Active' : 'Inactive' }}</p>

                        <div>
                            <h5>Images:</h5>
                            <div class="row">
                                @foreach($puja->images as $image)
                                    <div class="col-md-3 mb-3">
                                        <img src="{{ $image }}" alt="Puja Image" class="img-thumbnail">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <a href="{{ route('remedies.index') }}" class="btn btn-secondary mt-4">Back to List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
