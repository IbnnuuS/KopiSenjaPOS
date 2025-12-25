@extends('admin.masterAdmin')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        <!-- Summary Cards -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 bg-light-primary">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <span class="p-2 bg-white rounded-circle text-primary me-2"><i class="ti ti-cash fs-6"></i></span>
                        <h6 class="mb-0 fw-semibold text-primary">Today's Revenue</h6>
                    </div>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 bg-light-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <span class="p-2 bg-white rounded-circle text-warning me-2"><i
                                class="ti ti-shopping-cart fs-6"></i></span>
                        <h6 class="mb-0 fw-semibold text-warning">Today's Orders</h6>
                    </div>
                    <h4 class="fw-bold mb-0">{{ $todayOrders }}</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 bg-light-success">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <span class="p-2 bg-white rounded-circle text-success me-2"><i
                                class="ti ti-chart-line fs-6"></i></span>
                        <h6 class="mb-0 fw-semibold text-success">Total Revenue</h6>
                    </div>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 bg-light-info">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <span class="p-2 bg-white rounded-circle text-info me-2"><i class="ti ti-cup fs-6"></i></span>
                        <h6 class="mb-0 fw-semibold text-info">Total Menus</h6>
                    </div>
                    <h4 class="fw-bold mb-0">{{ $totalMenus }}</h4>
                </div>
            </div>
        </div>

        <!-- Sales Chart -->
        <div class="col-lg-8 d-flex align-items-strech">
            <div class="card w-100">
                <div class="card-body">
                    <div class="d-sm-flex d-block align-items-center justify-content-between mb-9">
                        <div class="mb-3 mb-sm-0">
                            <h5 class="card-title fw-semibold">Sales Overview</h5>
                            <p class="card-subtitle mb-0">Last 30 Days Revenue</p>
                        </div>
                    </div>
                    <div id="salesChart" style="height: 350px;"></div>
                </div>
            </div>
        </div>

        <!-- Recent Orders (Small Column) -->
        <div class="col-lg-4 d-flex align-items-strech">
            <div class="card w-100">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-4">Recent Transactions</h5>
                    <div class="table-responsive">
                        <table class="table text-nowrap mb-0 align-middle">
                            <thead class="text-dark fs-4">
                                <tr>
                                    <th class="border-bottom-0">
                                        <h6 class="fw-semibold mb-0">Invoice</h6>
                                    </th>
                                    <th class="border-bottom-0">
                                        <h6 class="fw-semibold mb-0">Total</h6>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                    <tr>
                                        <td class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0 text-truncate" style="max-width: 100px;">
                                                {{ $order->invoice_no }}</h6>
                                            <span class="fs-2 text-muted">{{ $order->created_at->format('d M H:i') }}</span>
                                        </td>
                                        <td class="border-bottom-0">
                                            <h6 class="fw-semibold mb-0 fs-4">Rp
                                                {{ number_format($order->total, 0, ',', '.') }}</h6>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">No orders yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 text-center">
                        <a href="{{ route('admin.reports.index') }}"
                            class="btn btn-outline-primary btn-sm rounded-pill">View All Report</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
        <script>
            var chartOptions = {
                series: [{
                    name: 'Revenue',
                    data: @json($revenues)
                }],
                chart: {
                    type: 'bar',
                    height: 350,
                    toolbar: {
                        show: false
                    },
                    fontFamily: 'Plus Jakarta Sans',
                    foreColor: '#adb0bb'
                },
                colors: ['#5D87FF'],
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '40%',
                        borderRadius: [6], // Rounded top
                        borderRadiusApplication: 'end',
                        borderRadiusWhenStacked: 'all'
                    }
                },
                dataLabels: {
                    enabled: false
                },
                xaxis: {
                    categories: @json($dates),
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            cssClass: 'grey--text lighten-2--text fill-color'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        formatter: function(value) {
                            return new Intl.NumberFormat('id-ID', {
                                notation: "compact",
                                compactDisplay: "short"
                            }).format(value);
                        }
                    }
                },
                grid: {
                    borderColor: 'rgba(0,0,0,0.1)',
                    strokeDashArray: 3,
                    xaxis: {
                        lines: {
                            show: false
                        }
                    }
                },
                tooltip: {
                    theme: 'light',
                    y: {
                        formatter: function(val) {
                            return "Rp " + new Intl.NumberFormat('id-ID').format(val);
                        }
                    }
                }
            };

            var chart = new ApexCharts(document.querySelector("#salesChart"), chartOptions);
            chart.render();
        </script>
    @endpush
@endsection
