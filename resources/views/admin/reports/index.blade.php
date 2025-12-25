@extends('admin.masterAdmin')

@section('title', 'Sales Reports')

@section('content')
    <div class="row">
        <!-- Filter Section -->
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-3">Filter Report</h5>
                    <form action="{{ route('admin.reports.index') }}" method="GET" class="row align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary">Filter Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="col-lg-3 col-md-6">
            <div class="card bg-primary text-white">
                <div class="card-body p-4">
                    <h6 class="mb-1 text-white">Total Transactions</h6>
                    <h3 class="fw-bold text-white mb-0">{{ number_format($totalTransactions) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card bg-success text-white">
                <div class="card-body p-4">
                    <h6 class="mb-1 text-white">Total Turnover</h6>
                    <h3 class="fw-bold text-white mb-0">Rp {{ number_format($totalTurnover, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card bg-info text-white">
                <div class="card-body p-4">
                    <h6 class="mb-1 text-white">Cash Payments</h6>
                    <h4 class="fw-bold text-white mb-0">Rp {{ number_format($cashTotal, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card bg-warning text-white">
                <div class="card-body p-4">
                    <h6 class="mb-1 text-white">QRIS Payments</h6>
                    <h4 class="fw-bold text-white mb-0">Rp {{ number_format($qrisTotal, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>

        <!-- Top Selling Menus -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-4">Top 10 Best Selling Menus</h5>
                    <div class="table-responsive">
                        <table class="table text-nowrap align-middle mb-0">
                            <thead>
                                <tr class="border-2 border-bottom border-primary border-0">
                                    <th scope="col" class="ps-0">Menu Name</th>
                                    <th scope="col" class="text-center">Qty Sold</th>
                                    <th scope="col" class="text-end">Revenue</th>
                                </tr>
                            </thead>
                            <tbody class="table-group-divider">
                                @forelse($topMenus as $menu)
                                    <tr>
                                        <th scope="row" class="ps-0 fw-medium">{{ $menu->menu_name_snapshot }}</th>
                                        <td class="text-center">{{ $menu->total_qty }}</td>
                                        <td class="text-end text-success fw-bold">Rp
                                            {{ number_format($menu->total_revenue, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">No Data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-4">Recent Transactions (Last 50)</h5>
                    <div class="table-responsive">
                        <table class="table text-nowrap align-middle mb-0">
                            <thead>
                                <tr class="border-2 border-bottom border-primary border-0">
                                    <th scope="col" class="ps-0">Invoice</th>
                                    <th scope="col">Time</th>
                                    <th scope="col" class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody class="table-group-divider">
                                @forelse($recentOrders as $order)
                                    <tr>
                                        <td class="ps-0">
                                            <span class="fw-medium">{{ $order->invoice_no }}</span><br>
                                            <span
                                                class="badge bg-light text-dark rounded-pill py-0">{{ $order->payment_method }}</span>
                                        </td>
                                        <td>{{ $order->created_at->format('d M H:i') }}</td>
                                        <td class="text-end fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">No Data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
