@extends('adminLayout.adminHeader')

@section('admin-page')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Edit Puja Details</strong>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('remedies.update', $puja->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $puja->name) }}" required>
                            </div>

                            <div class="form-group">
                                <label>Minimum Amount</label>
                                <input type="number" name="min_amount" class="form-control" value="{{ old('min_amount', $puja->min_amount) }}" required>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control">{{ old('description', $puja->description) }}</textarea>
                                
                            </div>

                            <div class="form-group">
                                <label>About</label>
                                <textarea name="about" id="about" class="form-control">{{ old('about', $puja->about) }}</textarea>
                                <script>
                                    CKEDITOR.replace('about');
                                </script>
                            </div>

                            <div class="form-group">
                                <label>Benefits</label>
                                <textarea name="benefits" id="benefits" class="form-control">{{ old('benefits', $puja->benefits) }}</textarea>
                                <script>
                                    CKEDITOR.replace('benefits');
                                </script>
                            </div>

                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="1" {{ $puja->status == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $puja->status == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Upload New Images</label>
                                <input type="file" name="images[]" multiple class="form-control-file">
                                <small>Current Images:</small>
                                <div class="row">
                                    @foreach($puja->images as $image)
                                        <div class="col-md-3 mb-3">
                                            <img src="{{ $image }}" alt="Puja Image" class="img-thumbnail">
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Update Puja</button>
                            <a href="{{ route('remedies.show', $puja->id) }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">bkLib.onDomLoaded(nicEditors.allTextAreas);</script>

@endsection
