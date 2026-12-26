<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $dateFrom = $validated['date_from'] ?? now()->startOfMonth()->toDateString();
        $dateTo = $validated['date_to'] ?? today()->toDateString();

        $isPrint = $request->boolean('print');

        $salesQuery = Sale::with('user')
            ->where('status', 'completed')
            ->whereDate('sale_date', '>=', $dateFrom)
            ->whereDate('sale_date', '<=', $dateTo)
            ->orderBy('sale_date', 'desc');

        $sales = $isPrint
            ? $salesQuery->get()
            : $salesQuery->paginate(10)->withQueryString();

        $totalSales = Sale::where('status', 'completed')
            ->whereDate('sale_date', '>=', $dateFrom)
            ->whereDate('sale_date', '<=', $dateTo)
            ->sum('total');

        $totalOrders = Sale::where('status', 'completed')
            ->whereDate('sale_date', '>=', $dateFrom)
            ->whereDate('sale_date', '<=', $dateTo)
            ->count();

        return view('reports.index', compact(
            'sales',
            'dateFrom',
            'dateTo',
            'totalSales',
            'totalOrders',
            'isPrint'
        ));
    }

    public function inventory(Request $request)
    {
        $isPrint = $request->boolean('print');

        $productsQuery = Product::with('category')
            ->orderBy('name');

        $products = $isPrint
            ? $productsQuery->get()
            : $productsQuery->paginate(15);

        $lowStockProducts = Product::whereColumn(
            'stock_qty',
            '<=',
            'reorder_level'
        )->count();

        $totalProducts = Product::count();

        return view('reports.inventory', compact(
            'products',
            'lowStockProducts',
            'totalProducts',
            'isPrint'
        ));
    }
}
