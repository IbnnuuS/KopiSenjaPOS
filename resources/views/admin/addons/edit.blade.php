@extends('admin.masterAdmin')

@section('title', 'Edit Add-on')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Edit Add-on</h5>
            <form action="{{ route('admin.addons.update', $addon->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Add-on Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $addon->name }}"
                        required>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Price (Rp)</label>
                    <input type="number" class="form-control" id="price" name="price" value="{{ $addon->price }}"
                        required min="0">
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                        {{ $addon->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active Status</label>
                </div>
                <button type="submit" class="btn btn-primary">Update Add-on</button>
                <a href="{{ route('admin.addons.index') }}" class="btn btn-light text-danger">Cancel</a>
            </form>
        </div>
    </div>
@endsection
