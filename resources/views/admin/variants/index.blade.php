@extends('admin.masterAdmin')

@section('title', 'Variants for ' . $menu->name)

@section('content')
    <div class="card w-100">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="card-title fw-semibold">Variants: {{ $menu->name }}</h5>
                    <a href="{{ route('admin.menus.index') }}" class="btn btn-sm btn-light text-primary"><i
                            class="ti ti-arrow-left"></i> Back to Menus</a>
                </div>
                <a href="{{ route('admin.menus.variants.create', $menu->id) }}" class="btn btn-primary">Add Variant</a>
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
                                <h6 class="fw-semibold mb-0">Price Change</h6>
                            </th>
                            <th class="border-bottom-0">
                                <h6 class="fw-semibold mb-0">Status</h6>
                            </th>
                            <th class="border-bottom-0">
                                <h6 class="fw-semibold mb-0">Actions</h6>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($variants as $variant)
                            <tr>
                                <td class="border-bottom-0">
                                    <h6 class="fw-semibold mb-1">{{ $variant->name }}</h6>
                                </td>
                                <td class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0 fs-4">
                                        @if ($variant->price_delta > 0)
                                            + Rp {{ number_format($variant->price_delta, 0, ',', '.') }}
                                        @elseif($variant->price_delta < 0)
                                            - Rp {{ number_format(abs($variant->price_delta), 0, ',', '.') }}
                                        @else
                                            No Change
                                        @endif
                                    </h6>
                                </td>
                                <td class="border-bottom-0">
                                    <div class="d-flex align-items-center gap-2">
                                        @if ($variant->is_active)
                                            <span class="badge bg-success rounded-3 fw-semibold">Active</span>
                                        @else
                                            <span class="badge bg-danger rounded-3 fw-semibold">Inactive</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="border-bottom-0">
                                    <a href="{{ route('admin.variants.edit', $variant->id) }}"
                                        class="btn btn-sm btn-outline-info">Edit</a>
                                    <form action="{{ route('admin.variants.destroy', $variant->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No Variants Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
