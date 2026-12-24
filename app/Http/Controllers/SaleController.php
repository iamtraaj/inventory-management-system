<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with('user')->latest();

        // Staff can view only their own sales.
        if ($request->user()->role === 'staff') {
            $query->where('user_id', $request->user()->id);
        }

        $sales = $query->paginate(10);

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();

        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'sale_date' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $sale = Sale::create([
                'user_id' => $request->user()->id,
                'invoice_no' => 'INV-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
                'customer_name' => $validated['customer_name'] ?? null,
                'sale_date' => $validated['sale_date'],
                'total' => 0,
                'status' => 'completed',
            ]);

            $total = 0;

            foreach ($validated['items'] as $item) {
                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = (int) $item['quantity'];

                if ($product->stock_qty < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => 'Insufficient stock for ' . $product->name .
                            '. Available stock: ' . $product->stock_qty . '.',
                    ]);
                }

                // Use the current server-side product selling price.
                $unitPrice = (float) $product->sale_price;
                $subtotal = round($quantity * $unitPrice, 2);

                $product->stock_qty -= $quantity;
                $product->save();

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'type' => 'sale',
                    'quantity_change' => -$quantity,
                    'balance_after' => $product->stock_qty,
                    'source_type' => 'sale',
                    'source_id' => $sale->id,
                ]);

                $total += $subtotal;
            }

            $sale->update(['total' => $total]);
        });

        return redirect()->route('sales.index')
            ->with('success', 'Sale completed and stock updated successfully.');
    }

    public function show(Request $request, Sale $sale)
    {
        if (
            $request->user()->role === 'staff' &&
            $sale->user_id !== $request->user()->id
        ) {
            abort(403, 'You are not authorized to view this invoice.');
        }

        $sale->load(['user', 'items.product']);

        return view('sales.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            $sale = Sale::whereKey($sale->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($sale->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'sale' => 'This sale has already been cancelled.',
                ]);
            }

            $items = $sale->items()->get();

            foreach ($items as $item) {
                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $product->stock_qty += $item->quantity;
                $product->save();

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'sale_cancellation',
                    'quantity_change' => $item->quantity,
                    'balance_after' => $product->stock_qty,
                    'source_type' => 'sale',
                    'source_id' => $sale->id,
                ]);
            }

            $sale->update(['status' => 'cancelled']);
        });

        return redirect()->route('sales.index')
            ->with('success', 'Sale cancelled and stock restored successfully.');
    }
}
