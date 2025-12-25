@extends('admin.masterAdmin')

@section('title', 'Configuration')

@section('content')
    <div class="container-fluid">
        <div class="card w-100 h-100 position-relative overflow-hidden">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Application Configuration</h5>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Store Information -->
                        <div class="col-md-6">
                            <div class="card shadow-none border">
                                <div class="card-header bg-light-primary">
                                    <h6 class="mb-0 text-primary fw-semibold"><i class="ti ti-building-store me-2"></i>Store
                                        Information</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="store_name" class="form-label">Store Name</label>
                                        <input type="text" class="form-control" id="store_name" name="store_name"
                                            value="{{ $settings['store_name'] ?? 'Kopi Senja' }}">
                                        <small class="text-muted">Displayed on POS Header and Receipt.</small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="store_address" class="form-label">Store Address</label>
                                        <textarea class="form-control" id="store_address" name="store_address" rows="3">{{ $settings['store_address'] ?? 'Jalan Kenangan No. 1' }}</textarea>
                                        <small class="text-muted">Displayed on Receipt Header.</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Settings -->
                        <div class="col-md-6">
                            <div class="card shadow-none border">
                                <div class="card-header bg-light-success">
                                    <h6 class="mb-0 text-success fw-semibold"><i class="ti ti-cash me-2"></i>Financial</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="tax_percent" class="form-label">Tax Percentage (%)</label>
                                        <input type="number" class="form-control" id="tax_percent" name="tax_percent"
                                            value="{{ $settings['tax_percent'] ?? '10' }}" min="0" max="100"
                                            step="0.1">
                                        <small class="text-muted">Applied to all orders automatically.</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Wi-Fi & Receipt Footer -->
                            <div class="card shadow-none border mt-3">
                                <div class="card-header bg-light-info">
                                    <h6 class="mb-0 text-info fw-semibold"><i class="ti ti-wifi me-2"></i>Receipt Footer
                                        (Wi-Fi)</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="wifi_ssid" class="form-label">Wi-Fi SSID (Name)</label>
                                        <input type="text" class="form-control" id="wifi_ssid" name="wifi_ssid"
                                            value="{{ $settings['wifi_ssid'] ?? 'Kopi Senja' }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="wifi_password" class="form-label">Wi-Fi Password</label>
                                        <input type="text" class="form-control" id="wifi_password" name="wifi_password"
                                            value="{{ $settings['wifi_password'] ?? '' }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary px-4 rounded-pill font-weight-medium">
                            <i class="ti ti-device-floppy me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
