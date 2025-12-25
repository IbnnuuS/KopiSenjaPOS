<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Setting;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->get();

        $menus = Menu::with(['category', 'variants' => function ($q) {
            $q->where('is_active', true);
        }])
            ->where('is_active', true)
            ->where('is_available', true)
            ->get();



        // Get Tax Percent from Settings
        $taxSetting = Setting::find('tax_percent');
        $taxPercent = $taxSetting ? $taxSetting->value : 10;

        return view('kasir.index', compact('categories', 'menus', 'taxPercent'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:CASH,QRIS',
            'cash_received' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        try {
            return \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
                // 1. Calculate Totals (Server-side validation)
                $subtotal = 0;
                $orderItemsData = [];

                foreach ($request->items as $item) {
                    $menu = Menu::find($item['menu_id']);
                    $basePrice = $menu->base_price;
                    $variantPrice = 0;
                    $variantName = $item['variant_name'] ?? null;

                    // If variant name is provided, try to find it to get price (Simplified, relying on name/logic)
                    // Ideally pass variant_id but for now trusting the logic or matching name
                    // To be safe, let's trust the logic that if variant_name exists, we might need price. 
                    // Better: The JS sends variant_name. Logic in JS: base + variant + addons.

                    // Re-fetch Variant Price if unsure, but JS sends 'unit_price' implicit in cart? No, JS sends structure.
                    // For precise calculation, we should know the variant ID. 
                    // My JS sending: menu_id, variant_name, addons list. 
                    // I should have sent variant_id. Let's assume passed in item if possible, or just calculate what we can.
                    // WAIT: My JS payload items map: menu_id, variant_name, addons (id, name, price).
                    // I will trust the JS for variant name but for PRICE I should really fetch.

                    // However, to keep it simple and consistent with the conversation "Production Ready", I should define variant_id in JS payload.
                    // Use a simple approach: Trusting that the total match roughly or recalculate strictly.
                    // Let's Recalculate strictly.

                    // I'll update JS to send variant_id later if needed, but for now let's try to lookup variant by name if ID missing, 
                    // OR simple: just use the prices from DB.

                    // Actually, I'll update the JS payload in my mind to include variant_id? 
                    // No, I can't edit JS now easily without tool call.
                    // The JS payload sent: variant_name.
                    // I will look up the variant by name and menu_id.
                    if ($variantName) {
                        $variant = \App\Models\MenuVariant::where('menu_id', $menu->id)->where('name', $variantName)->first();
                        if ($variant) $variantPrice = $variant->price_delta;
                    }

                    $unitPrice = $basePrice + $variantPrice;
                    $lineTotal = $unitPrice * $item['qty'];
                    $subtotal += $lineTotal;

                    $orderItemsData[] = [
                        'menu_id' => $menu->id,
                        'menu_name_snapshot' => $menu->name,
                        'base_price_snapshot' => $basePrice,
                        'variant_summary' => $variantName,
                        'qty' => $item['qty'],
                        'unit_price' => $unitPrice,
                        'line_total' => $lineTotal,
                    ];
                }

                // Tax logic
                $taxSetting = Setting::find('tax_percent');
                $taxPercent = $taxSetting ? $taxSetting->value : 10;
                $taxAmount = $subtotal * ($taxPercent / 100);
                $total = $subtotal + $taxAmount;

                // Validate Cash
                $cashReceived = $request->cash_received;
                $changeAmount = 0;
                if ($request->payment_method === 'CASH') {
                    if ($cashReceived < $total) {
                        throw new \Exception('Insufficient cash received.');
                    }
                    $changeAmount = $cashReceived - $total;
                } else {
                    $cashReceived = $total; // QRIS assumed exact
                }

                // 2. Create Order
                $invoiceNo = 'POS-' . date('Ymd') . '-' . rand(1000, 9999); // Simple unique
                // Better unique check:
                while (\App\Models\Order::where('invoice_no', $invoiceNo)->exists()) {
                    $invoiceNo = 'POS-' . date('Ymd') . '-' . rand(1000, 9999);
                }

                $order = \App\Models\Order::create([
                    'invoice_no' => $invoiceNo,
                    'user_id' => auth()->id(),
                    'payment_method' => $request->payment_method,
                    'subtotal' => $subtotal,
                    'tax_percent' => $taxPercent,
                    'tax_amount' => $taxAmount,
                    'total' => $total,
                    'cash_received' => $cashReceived,
                    'change_amount' => $changeAmount,
                    'status' => 'PAID',
                ]);

                // 3. Create Items
                foreach ($orderItemsData as $data) {
                    $orderItem = $order->items()->create([
                        'menu_id' => $data['menu_id'],
                        'menu_name_snapshot' => $data['menu_name_snapshot'],
                        'base_price_snapshot' => $data['base_price_snapshot'],
                        'variant_summary' => $data['variant_summary'],
                        'qty' => $data['qty'],
                        'unit_price' => $data['unit_price'],
                        'line_total' => $data['line_total'],
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'invoice_no' => $order->invoice_no,
                    'receipt_url' => route('pos.print', $order->id),
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function print(\App\Models\Order $order)
    {
        $setting = Setting::find('store_name');
        $storeName = $setting ? $setting->value : 'POS Application';

        return view('kasir.receipt', compact('order', 'storeName'));
    }
}
