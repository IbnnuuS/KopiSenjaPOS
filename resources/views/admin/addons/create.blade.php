@extends('admin.masterAdmin')

@section('title', 'Add Add-on')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Add New Add-on</h5>
            <form action="{{ route('admin.addons.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Add-on Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Price (Rp)</label>
                    <input type="number" class="form-control" id="price" name="price" required min="0">
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" checked>
                    <label class="form-check-label" for="is_active">Active Status</label>
                </div>
                <button type="submit" class="btn btn-primary">Save Add-on</button>
                <a href="{{ route('admin.addons.index') }}" class="btn btn-light text-danger">Cancel</a>
            </form>
        </div>
    </div>
@endsection
