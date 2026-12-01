<x-backend-layout title="Dashboard">

<style>
    .dash-card {
        background: #ffffff;
        border: 1px solid #edf2f7;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .dash-card:hover {
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
    }
    .dash-stat-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.6px;
        color: #8c9097;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    .dash-stat-value {
        font-size: 20px;
        font-weight: 800;
        color: #1e293b;
        line-height: 1.2;
    }
    .dash-section-title {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        margin-bottom: 0;
    }
    .dash-title-bar {
        display: inline-block;
        width: 3px;
        height: 15px;
        background: #6c5ce7;
        border-radius: 2px;
        margin-right: 8px;
    }
    .dash-date-badge {
        font-size: 11px;
        font-weight: 500;
        color: #475569;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 3px 10px;
    }
    .store-table th {
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
        padding: 10px 14px;
    }
    .store-table td {
        font-size: 13px;
        color: #334155;
        vertical-align: middle;
        padding: 10px 14px;
        border-bottom: 1px solid #f8fafc;
    }
    .store-badge {
        background: #6c5ce7;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
        min-width: 28px;
        display: inline-block;
        text-align: center;
    }
    .source-list-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 6px 0;
        font-size: 13px;
    }
    .source-label {
        font-weight: 600;
    }
    .source-val {
        color: #64748b;
        font-size: 12px;
        font-weight: 500;
    }
    .source-bar-wrapper {
        height: 7px;
        background: #f1f5f9;
        border-radius: 4px;
        overflow: hidden;
        display: flex;
        margin: 12px 0 16px 0;
    }
</style>

<div class="container-fluid px-3 py-3">

    {{-- ═══════════════════════════════════════════════════════════════
         ROW 1 & 2: 8 Metric Cards (Left) + Order Summary (Right)
    ═══════════════════════════════════════════════════════════════ --}}
    <div class="row g-3 mb-3">

        {{-- Left: 8 Cards in 2 Rows --}}
        <div class="col-xl-9 col-xxl-9">
            {{-- Top 4 Cards --}}
            <div class="row g-3 mb-3">
                {{-- 1. Today Sold --}}
                <div class="col-6 col-md-3">
                    <div class="dash-card p-3 h-100">
                        <div class="dash-stat-label">TODAY SOLD</div>
                        <div class="dash-stat-value">TK{{ number_format($data['todayRevenue'], 2) }}</div>
                    </div>
                </div>
                {{-- 2. Today Sold - Purchase --}}
                <div class="col-6 col-md-3">
                    <div class="dash-card p-3 h-100">
                        <div class="dash-stat-label">TODAY SOLD - PURCHASE</div>
                        <div class="dash-stat-value">TK{{ number_format($data['todaySoldMinusPurchase'], 2) }}</div>
                    </div>
                </div>
                {{-- 3. Today Expense --}}
                <div class="col-6 col-md-3">
                    <div class="dash-card p-3 h-100">
                        <div class="dash-stat-label">TODAY EXPENSE</div>
                        <div class="dash-stat-value">TK{{ number_format($data['todayExpense'], 2) }}</div>
                    </div>
                </div>
                {{-- 4. Today Sell Profit --}}
                <div class="col-6 col-md-3">
                    <div class="dash-card p-3 h-100">
                        <div class="dash-stat-label">TODAY SELL PROFIT</div>
                        <div class="dash-stat-value">TK{{ number_format($data['todaySellProfit'], 2) }}</div>
                    </div>
                </div>
            </div>

            {{-- Bottom 4 Cards --}}
            <div class="row g-3">
                {{-- 5. Total Products --}}
                <div class="col-6 col-md-3">
                    <div class="dash-card p-3 h-100">
                        <div class="dash-stat-label">TOTAL PRODUCTS</div>
                        <div class="dash-stat-value">{{ number_format($data['totalProducts']) }}</div>
                    </div>
                </div>
                {{-- 6. Total Stock --}}
                <div class="col-6 col-md-3">
                    <div class="dash-card p-3 h-100">
                        <div class="dash-stat-label">TOTAL STOCK</div>
                        <div class="dash-stat-value">{{ number_format($data['totalStock']) }}</div>
                    </div>
                </div>
                {{-- 7. Total Purchased --}}
                <div class="col-6 col-md-3">
                    <div class="dash-card p-3 h-100">
                        <div class="dash-stat-label">TOTAL PURCHASED</div>
                        <div class="dash-stat-value text-truncate" title="TK{{ number_format($data['totalPurchased'], 2) }}">
                            TK{{ number_format($data['totalPurchased'], 2) }}
                        </div>
                    </div>
                </div>
                {{-- 8. Total Price --}}
                <div class="col-6 col-md-3">
                    <div class="dash-card p-3 h-100">
                        <div class="dash-stat-label">TOTAL PRICE</div>
                        <div class="dash-stat-value text-truncate" title="TK{{ number_format($data['totalPrice'], 2) }}">
                            TK{{ number_format($data['totalPrice'], 2) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Order Summary Donut Card --}}
        <div class="col-xl-3 col-xxl-3">
            <div class="dash-card p-3 h-100 d-flex flex-column justify-content-between">
                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="dash-section-title">
                        <span class="dash-title-bar"></span>Order Summary
                    </h6>
                    <span class="dash-date-badge">{{ now()->format('d-m-Y') }}</span>
                </div>

                {{-- Chart + Legend --}}
                <div class="d-flex align-items-center justify-content-between gap-2 py-2 flex-grow-1">
                    {{-- Donut canvas --}}
                    <div class="position-relative d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; flex-shrink: 0;">
                        <canvas id="orderSummaryDonut" width="120" height="120"></canvas>
                        <div class="position-absolute text-center" style="pointer-events: none;">
                            <div style="font-size: 20px; font-weight: 800; line-height: 1; color: #1e293b;">
                                {{ $data['summaryTotalOrders'] }}
                            </div>
                            <div style="font-size: 11px; font-weight: 600; color: #64748b; margin-top: 2px;">
                                Orders
                            </div>
                        </div>
                    </div>

                    {{-- Legend list --}}
                    <div class="flex-grow-1 ps-2" style="font-size: 12px;">
                        {{-- On Delivered --}}
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="d-flex align-items-center text-secondary fw-semibold">
                                <span class="d-inline-block rounded-circle me-2" style="width: 9px; height: 9px; background: #00c07f;"></span>
                                On Delivered
                            </span>
                            <span class="fw-bold text-dark">{{ $data['onDeliveryPct'] }}%</span>
                        </div>
                        {{-- Delivered --}}
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="d-flex align-items-center text-secondary fw-semibold">
                                <span class="d-inline-block rounded-circle me-2" style="width: 9px; height: 9px; background: #6c5ce7;"></span>
                                Delivered
                            </span>
                            <span class="fw-bold text-dark">{{ $data['deliveredPct'] }}%</span>
                        </div>
                        {{-- Return --}}
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="d-flex align-items-center text-secondary fw-semibold">
                                <span class="d-inline-block rounded-circle me-2" style="width: 9px; height: 9px; background: #ff3838;"></span>
                                Return
                            </span>
                            <span class="fw-bold text-dark">{{ $data['returnPct'] }}%</span>
                        </div>
                        {{-- Return Received --}}
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="d-flex align-items-center text-secondary fw-semibold">
                                <span class="d-inline-block rounded-circle me-2" style="width: 9px; height: 9px; background: #00a8ff;"></span>
                                Return Received
                            </span>
                            <span class="fw-bold text-dark">{{ $data['returnRecvPct'] }}%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         ROW 3 & 4: Left (Store Report + Order Source) | Right (Hourly)
    ═══════════════════════════════════════════════════════════════ --}}
    <div class="row g-3">

        {{-- Left Column: Store Report & Order Source --}}
        <div class="col-xl-4 col-xxl-4 d-flex flex-column gap-3">

            {{-- 1. Store Report --}}
            <div class="dash-card p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="dash-section-title">
                        <span class="dash-title-bar"></span>Store Report
                    </h6>
                    <span class="text-muted fw-semibold" style="font-size: 11px;">{{ now()->format('Y-m-d') }}</span>
                </div>

                <div class="table-responsive">
                    <table class="table store-table mb-0">
                        <thead>
                            <tr style="background: #f8faff;">
                                <th>Store Name</th>
                                <th class="text-end">Sales Item</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data['storeReport'] as $store)
                            <tr>
                                <td class="fw-semibold">{{ $store->name }}</td>
                                <td class="text-end">
                                    <span class="store-badge">{{ $store->today_orders_count }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="fw-semibold">Main Store</td>
                                <td class="text-end"><span class="store-badge">{{ $data['todayOrderCount'] }}</span></td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 2. Order Source --}}
            <div class="dash-card p-3 flex-grow-1">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="dash-section-title">
                        <span class="dash-title-bar"></span>Order Source
                    </h6>
                    <span class="dash-date-badge">{{ now()->format('d-m-Y') }}</span>
                </div>

                {{-- Total + Pill badge --}}
                <div class="d-flex align-items-center gap-2 mt-2">
                    <span style="font-size: 26px; font-weight: 800; color: #1e293b;">
                        {{ $data['totalSourceOrders'] }}
                    </span>
                    @php
                        $rate = $data['totalOrders'] > 0 ? round(($data['totalSourceOrders'] / $data['totalOrders']) * 100, 2) : 0;
                    @endphp
                    <span class="badge" style="background: #e6fcf5; color: #00c07f; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px;">
                        {{ $rate }}%
                    </span>
                </div>

                {{-- Multi-colored progress bar --}}
                @php
                    $sourceColors = [
                        'Direct'     => '#6c5ce7',
                        'Incomplete' => '#00a8ff',
                        'Whatsapp'   => '#00c07f',
                        'Page'       => '#ff9f43',
                        'Call'       => '#ff5252',
                        'Instagram'  => '#e056fd',
                    ];
                    $totalSrc = $data['totalSourceOrders'] > 0 ? $data['totalSourceOrders'] : 1;
                @endphp
                <div class="source-bar-wrapper">
                    @foreach($data['sourceList'] as $label => $val)
                        @if($val > 0)
                            <div style="width: {{ ($val / $totalSrc) * 100 }}%; background: {{ $sourceColors[$label] ?? '#a55eea' }}; height: 100%;"
                                 title="{{ $label }}: {{ $val }}"></div>
                        @endif
                    @endforeach
                    @if($data['totalSourceOrders'] == 0)
                        <div style="width: 100%; background: #6c5ce7; height: 100%;"></div>
                    @endif
                </div>

                {{-- Source list breakdown --}}
                <div>
                    @foreach($data['sourceList'] as $label => $val)
                        <div class="source-list-item">
                            <span class="source-label" style="color: {{ $sourceColors[$label] ?? '#6c5ce7' }};">
                                {{ $label }}
                            </span>
                            <span class="source-val">{{ $val }} Sale</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- Right Column: Hourly Order Report --}}
        <div class="col-xl-8 col-xxl-8">
            <div class="dash-card p-3 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="dash-section-title">
                        <span class="dash-title-bar"></span>Hourly Order Report
                    </h6>
                    <div class="d-flex align-items-center gap-3" style="font-size: 11px; font-weight: 600; color: #64748b;">
                        <span class="d-flex align-items-center gap-1">
                            <span style="display:inline-block; width:14px; height:10px; background: #c7ecee; border-radius: 2px;"></span>
                            Yesterday Orders
                        </span>
                        <span class="d-flex align-items-center gap-1">
                            <span style="display:inline-block; width:14px; height:10px; background: #48dbfb; border-radius: 2px;"></span>
                            Today Orders
                        </span>
                    </div>
                </div>

                <div class="flex-grow-1 position-relative" style="min-height: 420px;">
                    <canvas id="hourlyOrderChart"></canvas>
                </div>
            </div>
        </div>

    </div>

</div>

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {

    // ─────────────────────────────────────────────────────────────
    // 1. Order Summary Donut Chart
    // ─────────────────────────────────────────────────────────────
    var donutCanvas = document.getElementById('orderSummaryDonut');
    if (donutCanvas) {
        var onDeliveryCount = {{ $data['onDeliveryCount'] ?? 0 }};
        var deliveredCount  = {{ $data['deliveredCount'] ?? 0 }};
        var returnCount     = {{ $data['returnCount'] ?? 0 }};
        var returnRecvCount = {{ $data['returnRecvCount'] ?? 0 }};

        // If all are 0, show a placeholder ring so it renders gracefully
        var chartData = [onDeliveryCount, deliveredCount, returnCount, returnRecvCount];
        var chartColors = ['#00c07f', '#6c5ce7', '#ff3838', '#00a8ff'];

        var isAllZero = chartData.every(function(val) { return val === 0; });
        if (isAllZero) {
            chartData = [1];
            chartColors = ['#e2e8f0'];
        }

        new Chart(donutCanvas, {
            type: 'doughnut',
            data: {
                labels: ['On Delivered', 'Delivered', 'Return', 'Return Received'],
                datasets: [{
                    data: chartData,
                    backgroundColor: chartColors,
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverBorderColor: '#ffffff'
                }]
            },
            options: {
                responsive: false,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        enabled: !isAllZero,
                        callbacks: {
                            label: function(context) {
                                var label = context.label || '';
                                var value = context.raw || 0;
                                return ' ' + label + ': ' + value + ' Orders';
                            }
                        }
                    }
                }
            }
        });
    }

    // ─────────────────────────────────────────────────────────────
    // 2. Hourly Order Report (Double Bar Chart)
    // ─────────────────────────────────────────────────────────────
    var hourlyCanvas = document.getElementById('hourlyOrderChart');
    if (hourlyCanvas) {
        var labels = [
            '12 AM', '1 AM', '2 AM', '3 AM', '4 AM', '5 AM', '6 AM', '7 AM',
            '8 AM', '9 AM', '10 AM', '11 AM', '12 PM', '1 PM', '2 PM', '3 PM',
            '4 PM', '5 PM', '6 PM', '7 PM', '8 PM', '9 PM', '10 PM', '11 PM'
        ];

        var yesterdayOrders = {!! json_encode(array_column($data['hourlyData'], 'yesterday')) !!};
        var todayOrders     = {!! json_encode(array_column($data['hourlyData'], 'today')) !!};

        new Chart(hourlyCanvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Yesterday Orders',
                        data: yesterdayOrders,
                        backgroundColor: '#dff9fb',
                        hoverBackgroundColor: '#c7ecee',
                        borderColor: '#c7ecee',
                        borderWidth: 0,
                        borderRadius: 2,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    },
                    {
                        label: 'Today Orders',
                        data: todayOrders,
                        backgroundColor: '#48dbfb',
                        hoverBackgroundColor: '#0abde3',
                        borderColor: '#0abde3',
                        borderWidth: 0,
                        borderRadius: 2,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleFont: { size: 12, weight: '700' },
                        bodyFont: { size: 11 },
                        padding: 10,
                        cornerRadius: 6
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 11, weight: '500' },
                            color: '#64748b',
                            maxRotation: 0,
                            autoSkip: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f1f5f9',
                            drawBorder: false
                        },
                        ticks: {
                            font: { size: 11, weight: '500' },
                            color: '#64748b',
                            stepSize: 2
                        }
                    }
                }
            }
        });
    }

});
</script>
@endpush

</x-backend-layout>
