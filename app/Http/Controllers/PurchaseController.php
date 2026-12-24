<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'user'])
            ->latest()
            ->paginate(10);

        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_cost' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $purchase = Purchase::create([
                'supplier_id' => $validated['supplier_id'],
                'user_id' => $request->user()->id,
                'reference_no' => 'PUR-' . now()->format('YmdHis') . '-' . strtoupper(\Illuminate\Support\Str::random(4)),
                'purchase_date' => $validated['purchase_date'],
                'total' => 0,
                'status' => 'completed',
            ]);

            $total = 0;

            foreach ($validated['items'] as $item) {
                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = (int) $item['quantity'];
                $unitCost = (float) $item['unit_cost'];
                $subtotal = round($quantity * $unitCost, 2);

                $product->stock_qty += $quantity;
                $product->save();

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_cost' => $unitCost,
                    'subtotal' => $subtotal,
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'type' => 'purchase',
                    'quantity_change' => $quantity,
                    'balance_after' => $product->stock_qty,
                    'source_type' => 'purchase',
                    'source_id' => $purchase->id,
                ]);

                $total += $subtotal;
            }

            $purchase->update(['total' => $total]);
        });

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase recorded and stock updated successfully.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'user', 'items.product']);

        return view('purchases.show', compact('purchase'));
    }

    public function destroy(Purchase $purchase)
    {
        DB::transaction(function () use ($purchase) {
            $purchase = Purchase::whereKey($purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($purchase->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'purchase' => 'This purchase has already been cancelled.',
                ]);
            }

            $items = $purchase->items()->get();

            foreach ($items as $item) {
                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($product->stock_qty < $item->quantity) {
                    throw ValidationException::withMessages([
                        'purchase' => 'This purchase cannot be cancelled because current stock would become negative for ' . $product->name . '.',
                    ]);
                }

                $product->stock_qty -= $item->quantity;
                $product->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'purchase_cancellation',
                    'quantity_change' => -$item->quantity,
                    'balance_after' => $product->stock_qty,
                    'source_type' => 'purchase',
                    'source_id' => $purchase->id,
                ]);
            }

            $purchase->update(['status' => 'cancelled']);
        });

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase cancelled and stock reversed successfully.');
    }
}
