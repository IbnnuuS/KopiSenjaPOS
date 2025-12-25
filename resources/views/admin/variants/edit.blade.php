@extends('admin.masterAdmin')

@section('title', 'Edit Variant')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Edit Variant: {{ $variant->name }}</h5>
            <form action="{{ route('admin.variants.update', $variant->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Variant Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $variant->name }}"
                        required>
                </div>
                <div class="mb-3">
                    <label for="price_delta" class="form-label">Price Difference (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" id="price_delta" name="price_delta"
                            value="{{ $variant->price_delta }}" required>
                    </div>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                        {{ $variant->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active Status</label>
                </div>
                <button type="submit" class="btn btn-primary">Update Variant</button>
                <a href="{{ route('admin.menus.variants.index', $menu->id) }}" class="btn btn-light text-danger">Cancel</a>
            </form>
        </div>
    </div>
@endsection
