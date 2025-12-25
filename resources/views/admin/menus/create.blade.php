@extends('admin.masterAdmin')

@section('title', 'Add Menu')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Add New Menu</h5>
            <form action="{{ route('admin.menus.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Menu Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="category_id" class="form-label">Category</label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">-- Select Category --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="base_price" class="form-label">Base Price (Rp)</label>
                    <input type="number" class="form-control" id="base_price" name="base_price" required min="0">
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_available" name="is_available" checked>
                    <label class="form-check-label" for="is_available">Available (Stock ready)</label>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" checked>
                    <label class="form-check-label" for="is_active">Active (Show in POS)</label>
                </div>
                <button type="submit" class="btn btn-primary">Save Menu</button>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-light text-danger">Cancel</a>
            </form>
        </div>
    </div>
@endsection
