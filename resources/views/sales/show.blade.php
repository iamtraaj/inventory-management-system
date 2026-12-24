@extends('layouts.app')

@section('content')
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Sale Invoice</h2>

      <div>
        <button onclick="window.print()" class="btn btn-primary">
          Print Invoice
        </button>

        <a href="{{ route('sales.index') }}" class="btn btn-secondary">
          Back to Sales
        </a>
      </div>
    </div>

    @if($errors->any())
      <div class="alert alert-danger">
        @foreach($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <div class="card" id="invoice">
      <div class="card-body p-4">
        <div class="text-center mb-4">
          <h2>INVENTORY MANAGEMENT SYSTEM</h2>
          <h4>SALES INVOICE</h4>
        </div>

        <hr>

        <div class="row mb-4">
          <div class="col-md-6">
            <p><strong>Invoice Number:</strong> {{ $sale->invoice_no }}</p>
            <p><strong>Customer:</strong> {{ $sale->customer_name ?: 'Walk-in Customer' }}</p>
          </div>

          <div class="col-md-6 text-md-end">
            <p><strong>Sale Date:</strong> {{ $sale->sale_date->format('d M Y') }}</p>
            <p><strong>Created By:</strong> {{ $sale->user->name }}</p>
            <p>
              <strong>Status:</strong>
              {{ ucfirst($sale->status) }}
            </p>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered">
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
                  <td>{{ $item->product->name }}</td>
                  <td>{{ $item->product->sku }}</td>
                  <td class="text-end">{{ $item->quantity }}</td>
                  <td class="text-end">
                    ₹{{ number_format($item->unit_price, 2) }}
                  </td>
                  <td class="text-end">
                    ₹{{ number_format($item->subtotal, 2) }}
                  </td>
                </tr>
              @endforeach
            </tbody>

            <tfoot>
              <tr>
                <th colspan="5" class="text-end">Grand Total</th>
                <th class="text-end">
                  ₹{{ number_format($sale->total, 2) }}
                </th>
              </tr>
            </tfoot>
          </table>
        </div>

        <div class="text-center mt-5">
          <p>Thank you for your business.</p>
        </div>
      </div>
    </div>
  </div>

  <style>
    @media print {
      body {
        background: #fff !important;
      }

      nav,
      header,
      footer,
      .btn,
      .alert {
        display: none !important;
      }

      .container {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
      }

      #invoice {
        border: none !important;
        box-shadow: none !important;
      }

      #invoice .card-body {
        padding: 0 !important;
      }
    }
  </style>
@endsection