@extends('layouts.app')

@section('title', 'Sale Invoice')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 no-print">
        <div>
            <h2 class="fw-bold mb-1">Sale Invoice</h2>
            <p class="text-muted mb-0">
                Invoice: {{ $sale->invoice_no }}
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
                Back to Sales
            </a>

            <button onclick="window.print()" class="btn btn-primary">
                Print Invoice
            </button>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger no-print">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card mx-auto invoice-card" id="invoice" style="max-width: 1000px;">
        <div class="card-body p-4 p-md-5">

            {{-- Invoice Header --}}
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-2">INVENTORY MANAGEMENT SYSTEM</h2>
                <h5 class="text-muted mb-0">SALES INVOICE</h5>
            </div>

            <hr class="mb-4">

            {{-- Invoice Information --}}
            <div class="row g-4 mb-4">

                <div class="col-12 col-md-6">
                    <p class="text-muted small mb-1">Invoice Number</p>
                    <h6 class="fw-bold">{{ $sale->invoice_no }}</h6>

                    <p class="text-muted small mb-1 mt-3">Customer</p>
                    <h6 class="fw-semibold">
                        {{ $sale->customer_name ?: 'Walk-in Customer' }}
                    </h6>
                </div>

                <div class="col-12 col-md-6 text-md-end">
                    <p class="text-muted small mb-1">Sale Date</p>
                    <h6 class="fw-semibold">
                        {{ $sale->sale_date->format('d M Y') }}
                    </h6>

                    <p class="text-muted small mb-1 mt-3">Created By</p>
                    <h6 class="fw-semibold">{{ $sale->user->name }}</h6>

                    <p class="text-muted small mb-1 mt-3">Status</p>

                    @if($sale->status === 'completed')
                        <span class="badge bg-success">Completed</span>
                    @else
                        <span class="badge bg-danger">Cancelled</span>
                    @endif
                </div>

            </div>

            {{-- Invoice Items --}}
            <h5 class="fw-semibold mb-3">Invoice Items</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle invoice-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>SKU</th>
                            <th class="text-end">Quantity</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($sale->items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td class="fw-semibold">
                                    {{ $item->product->name }}
                                </td>

                                <td>{{ $item->product->sku }}</td>

                                <td class="text-end">
                                    {{ $item->quantity }}
                                </td>

                                <td class="text-end">
                                    ₹{{ number_format((float) $item->unit_price, 2) }}
                                </td>

                                <td class="text-end fw-semibold">
                                    ₹{{ number_format((float) $item->subtotal, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-end py-3">
                                Grand Total
                            </th>

                            <th class="text-end py-3">
                                ₹{{ number_format((float) $sale->total, 2) }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Invoice Footer --}}
            <div class="text-center mt-5 pt-3 border-top">
                <h6 class="fw-semibold mb-1">Thank You for Your Business!</h6>
                <p class="text-muted small mb-0">
                    Generated by Inventory Management System
                </p>
            </div>

        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .invoice-card {
        border-radius: 10px;
    }

    .invoice-table th {
        white-space: nowrap;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        body {
            background: #ffffff !important;
            color: #000000 !important;
            font-size: 11px !important;
        }

        nav,
        header,
        footer,
        .navbar,
        .no-print,
        .btn,
        .alert {
            display: none !important;
        }

        .container,
        .container-fluid {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .invoice-card {
            width: 100% !important;
            max-width: 100% !important;
            border: none !important;
            box-shadow: none !important;
            margin: 0 !important;
        }

        .invoice-card .card-body {
            padding: 0 !important;
        }

        .invoice-table {
            width: 100% !important;
            border-collapse: collapse !important;
        }

        .invoice-table th,
        .invoice-table td {
            border: 1px solid #cccccc !important;
            padding: 7px !important;
            color: #000000 !important;
        }

        .invoice-table thead {
            display: table-header-group;
        }

        .invoice-table tr {
            break-inside: avoid;
        }

        .badge {
            border: 1px solid #777 !important;
            color: #000 !important;
            background: #fff !important;
        }

        .text-muted {
            color: #555 !important;
        }
    }
</style>
@endpush