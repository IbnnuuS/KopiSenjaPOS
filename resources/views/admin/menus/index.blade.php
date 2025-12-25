@extends('admin.masterAdmin')

@section('title', 'Menus')

@section('content')
    <div class="card w-100">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="card-title fw-semibold">Menu List</h5>
                <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">Add Menu</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table text-nowrap mb-0 align-middle">
                    <thead class="text-dark fs-4">
                        <tr>
                            <th class="border-bottom-0">
                                <h6 class="fw-semibold mb-0">Name</h6>
                            </th>
                            <th class="border-bottom-0">
                                <h6 class="fw-semibold mb-0">Category</h6>
                            </th>
                            <th class="border-bottom-0">
                                <h6 class="fw-semibold mb-0">Price</h6>
                            </th>
                            <th class="border-bottom-0">
                                <h6 class="fw-semibold mb-0">Status</h6>
                            </th>
                            <th class="border-bottom-0">
                                <h6 class="fw-semibold mb-0">Availability</h6>
                            </th>
                            <th class="border-bottom-0">
                                <h6 class="fw-semibold mb-0">Actions</h6>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $menu)
                            <tr>
                                <td class="border-bottom-0">
                                    <h6 class="fw-semibold mb-1">{{ $menu->name }}</h6>
                                </td>
                                <td class="border-bottom-0">
                                    <span class="fw-normal">{{ $menu->category->name ?? '-' }}</span>
                                </td>
                                <td class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0 fs-4">Rp {{ number_format($menu->base_price, 0, ',', '.') }}
                                    </h6>
                                </td>
                                <td class="border-bottom-0">
                                    <div class="d-flex align-items-center gap-2">
                                        @if ($menu->is_active)
                                            <span class="badge bg-success rounded-3 fw-semibold">Active</span>
                                        @else
                                            <span class="badge bg-danger rounded-3 fw-semibold">Inactive</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="border-bottom-0">
                                    <div class="d-flex align-items-center gap-2">
                                        @if ($menu->is_available)
                                            <span class="badge bg-primary rounded-3 fw-semibold">Available</span>
                                        @else
                                            <span class="badge bg-secondary rounded-3 fw-semibold">Unavailable</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="border-bottom-0">
                                    <a href="{{ route('admin.menus.variants.index', $menu->id) }}"
                                        class="btn btn-sm btn-outline-warning">Variants</a>
                                    <a href="{{ route('admin.menus.edit', $menu->id) }}"
                                        class="btn btn-sm btn-outline-info">Edit</a>
                                    <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No Menus Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
