@extends('admin.masterAdmin')

@section('title', 'Add Variant')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Add Variant for {{ $menu->name }}</h5>
            <form action="{{ route('admin.menus.variants.store', $menu->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Variant Name (e.g. Hot, Ice, Size L)</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="price_delta" class="form-label">Price Difference (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" id="price_delta" name="price_delta" value="0"
                            required>
                    </div>
                    <small class="text-muted">Enter positive value for extra charge, negative for discount, or 0 for same
                        price.</small>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" checked>
                    <label class="form-check-label" for="is_active">Active Status</label>
                </div>
                <button type="submit" class="btn btn-primary">Save Variant</button>
                <a href="{{ route('admin.menus.variants.index', $menu->id) }}" class="btn btn-light text-danger">Cancel</a>
            </form>
        </div>
    </div>
@endsection
