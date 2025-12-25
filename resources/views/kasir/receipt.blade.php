<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Receipt {{ $order->invoice_no }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            /* Monospace for alignment */
            font-size: 12px;
            margin: 0;
            padding: 10px;
            width: 80mm;
            /* Standard Thermal Paper Width */
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .fw-bold {
            font-weight: bold;
        }

        .border-bottom {
            border-bottom: 1px dashed #000;
            margin: 5px 0;
        }

        .mb-2 {
            margin-bottom: 5px;
        }

        .qty {
            width: 10%;
            float: left;
        }

        .item {
            width: 60%;
            float: left;
        }

        .price {
            width: 30%;
            float: left;
            text-align: right;
        }

        .row {
            overflow: hidden;
            margin-bottom: 2px;
        }

        .clear {
            clear: both;
        }

        @media print {
            @page {
                margin: 0;
                size: auto;
            }

            body {
                margin: 0;
                padding: 5px;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

@php
    $settings = \App\Models\Setting::all()->pluck('value', 'key');
@endphp

<body onload="window.print()">
    <div class="text-center mb-2">
        <h3 style="margin:0">{{ $settings['store_name'] ?? 'Kopi Senja' }}</h3>
        <p style="margin:0">{{ $settings['store_address'] ?? 'Jalan Kenangan No. 1' }}</p>
    </div>

    <div class="border-bottom"></div>

    <div>
        Invoice: {{ $order->invoice_no }}<br>
        Date: {{ $order->created_at->format('d/m/Y H:i') }}<br>
        Cashier: {{ $order->user->name }}
    </div>

    <div class="border-bottom"></div>

    <!-- Items -->
    @foreach ($order->items as $item)
        <div class="row">
            <div class="qty">{{ $item->qty }}x</div>
            <div class="item">
                {{ $item->menu_name_snapshot }}
                @if ($item->variant_summary)
                    <br><small>({{ $item->variant_summary }})</small>
                @endif
            </div>
            <div class="price">{{ number_format($item->line_total, 0, ',', '.') }}</div>
        </div>
    @endforeach

    <div class="border-bottom"></div>

    <div class="row">
        <div class="item text-right">Subtotal:</div>
        <div class="price">{{ number_format($order->subtotal, 0, ',', '.') }}</div>
    </div>
    <div class="row">
        <div class="item text-right">Tax ({{ $order->tax_percent }}%):</div>
        <div class="price">{{ number_format($order->tax_amount, 0, ',', '.') }}</div>
    </div>
    <div class="row fw-bold" style="font-size: 14px; margin-top: 5px;">
        <div class="item text-right">TOTAL:</div>
        <div class="price">{{ number_format($order->total, 0, ',', '.') }}</div>
    </div>

    <div class="border-bottom"></div>

    <div class="row">
        <div class="item text-right">Payment ({{ $order->payment_method }}):</div>
        <div class="price">{{ number_format($order->cash_received, 0, ',', '.') }}</div>
    </div>
    <div class="row">
        <div class="item text-right">Change:</div>
        <div class="price">{{ number_format($order->change_amount, 0, ',', '.') }}</div>
    </div>

    <div class="text-center" style="margin-top: 20px;">
        <p>Thank you for your visit!</p>
        <div class="border-bottom" style="margin: 10px 0;"></div>
        <p style="margin: 2px 0;"><strong>Wi-Fi Access</strong></p>
        <p style="margin: 2px 0;">SSID: {{ $settings['wifi_ssid'] ?? '-' }}</p>
        <p style="margin: 2px 0;">Pass: {{ $settings['wifi_password'] ?? '-' }}</p>
        <p>***</p>
    </div>

    <div class="no-print text-center" style="margin-top: 20px;">
        <button onclick="window.print()">Print Receipt</button>
        <button onclick="window.close()">Close</button>
    </div>
</body>

</html>
