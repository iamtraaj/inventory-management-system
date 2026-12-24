<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalProducts = Product::count();

        $todaySales = Sale::whereDate('sale_date', today())
            ->where('status', 'completed')
            ->sum('total');

        $stockValue = Product::select(
            DB::raw('SUM(stock_qty * cost_price) as total')
        )->value('total') ?? 0;

        $lowStockProducts = Product::with('category')
            ->whereColumn('stock_qty', '<=', 'reorder_level')
            ->orderBy('stock_qty')
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'todaySales',
            'stockValue',
            'lowStockProducts'
        ));
    }

    public function staff()
    {
        $totalProducts = Product::count();

        $lowStockProducts = Product::with('category')
            ->whereColumn('stock_qty', '<=', 'reorder_level')
            ->orderBy('stock_qty')
            ->get();

        return view('staff.dashboard', compact(
            'totalProducts',
            'lowStockProducts'
        ));
    }
}
