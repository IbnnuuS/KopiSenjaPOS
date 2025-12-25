@extends('admin.masterAdmin')

@section('title', 'Edit Category')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Edit Category</h5>
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Category Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $category->name }}"
                        required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                        {{ $category->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active Status</label>
                </div>
                <button type="submit" class="btn btn-primary">Update Category</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-light text-danger">Cancel</a>
            </form>
        </div>
    </div>
@endsection
