@extends('layouts.app')

@section('content')
    <div class="container-fluid py-2">

        {{-- Page heading --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Inventory Report</h2>
                <p class="text-muted mb-0">Review current stock levels and identify products requiring replenishment.</p>
            </div>

            <a href="{{ route('reports.inventory', ['print' => 1]) }}" class="btn btn-outline-primary">
                <i class="bi bi-printer me-1"></i> Print Report
            </a>
        </div>

        {{-- Summary cards --}}
        <div class="row g-3 mb-4">

            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted fw-semibold mb-2">Total Products</p>
                                <h2 class="fw-bold mb-0">{{ $totalProducts }}</h2>
                            </div>
                            <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                                <i class="bi bi-box-seam fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted fw-semibold mb-2">Low Stock Products</p>
                                <h2 class="fw-bold mb-0 text-danger">{{ $lowStockProducts }}</h2>
                            </div>
                            <div class="rounded-3 bg-danger bg-opacity-10 text-danger p-3">
                                <i class="bi bi-exclamation-triangle fs-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Inventory table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 px-4 py-3">
                <div>
                    <h5 class="fw-bold mb-1">Current Inventory</h5>
                    <small class="text-muted">Product quantities and reorder thresholds</small>
                </div>
            </div>

            <div class="card-body px-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>SKU</th>
                                <th>Category</th>
                                <th class="text-end">Current Stock</th>
                                <th class="text-end">Reorder Level</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td class="fw-semibold">{{ $product->name }}</td>
                                    <td>{{ $product->sku }}</td>
                                    <td>{{ $product->category->name }}</td>
                                    <td class="text-end fw-semibold">{{ $product->stock_qty }}</td>
                                    <td class="text-end">{{ $product->reorder_level }}</td>
                                    <td>
                                        @if($product->isLowStock())
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2">
                                                Low Stock
                                            </span>
                                        @else
                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                                In Stock
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">
                                        No products found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(!$isPrint)
                    <div class="mt-3 inventory-pagination">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>

    @if($isPrint)
        <script>
            window.addEventListener('load', function () {
                window.print();
            });
        </script>
    @endif
@endsection

@push('styles')
    <style>
        @media (max-width: 575.98px) {
            .card-body {
                padding: 1rem !important;
            }

            table {
                min-width: 650px;
            }
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 12mm;
            }

            body {
                background: #fff !important;
                color: #000 !important;
                font-size: 11px;
            }

            .navbar,
            button,
            .inventory-pagination,
            footer {
                display: none !important;
            }

            main {
                padding: 0 !important;
                margin: 0 !important;
            }

            .container-fluid {
                width: 100% !important;
                max-width: none !important;
                padding: 0 !important;
            }

            .card {
                border: 1px solid #ddd !important;
                box-shadow: none !important;
                break-inside: avoid;
            }

            .card-header {
                border-bottom: 1px solid #ddd !important;
            }

            .table-responsive {
                overflow: visible !important;
            }

            table {
                width: 100% !important;
                min-width: 0 !important;
                font-size: 10px;
            }

            thead {
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
            }
        }
    </style>
@endpush