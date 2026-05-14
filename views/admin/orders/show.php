@extends('layouts.admin')

@section('title', 'Order Details: #' . $order->order_number)
@section('description', 'View all details, update status, manage shipping, and process returns for order #' . $order->order_number)

@section('content')

<div class="order-detail-page">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Order #{{ $order->order_number }}</h1>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary" onclick="window.print()"><i class="fas fa-print me-1"></i> Print Invoice</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Back to Orders</a>
        </div>
    </div>

    {{-- 1. ORDER HEADER & STATUS --}}
    <div class="card p-3 mb-4 bg-light">
        <div class="row align-items-center">
            <div class="col-md-3">
                <p class="mb-1 text-muted">Placed On:</p>
                <h5 class="fw-bold">{{ $order->created_at->format('M d, Y H:i A') }}</h5>
            </div>
            <div class="col-md-3">
                <p class="mb-1 text-muted">Customer Type:</p>
                <h5>
                    <span class="badge @if($order->is_b2b_order) bg-info @else bg-primary @endif">
                        {{ $order->is_b2b_order ? 'B2B Professional' : 'Retail Customer' }}
                    </span>
                    @if ($order->is_b2b_order && $order->po_number)
                        <small class="text-info d-block">PO: {{ $order->po_number }}</small>
                    @endif
                </h5>
            </div>
            <div class="col-md-3">
                <p class="mb-1 text-muted">Payment Method:</p>
                <h5>{{ $order->payment_method }}</h5>
            </div>
            <div class="col-md-3 text-end">
                <p class="mb-1 text-muted">Current Status:</p>
                @include('admin.partials.order-status-badge', ['status' => $order->status])
            </div>
        </div>
    </div>

    <div class="row">
        
        {{-- LEFT COLUMN: ITEMS AND CUSTOMER DATA --}}
        <div class="col-lg-8">

            {{-- A. ORDERED ITEMS --}}
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-boxes me-2"></i> Items in Order
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped table-borderless mb-0">
                        <thead>
                            <tr>
                                <th>Product / Part #</th>
                                <th class="text-center">QTY</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Core Charge</th>
                                <th class="text-end">Line Total</th>
                                <th class="text-center">Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.products.edit', $item->product_id) }}" class="fw-bold">{{ $item->product_name }}</a>
                                    <p class="small text-muted mb-0">Part #: {{ $item->part_number }}</p>
                                </td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">${{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-end text-warning">+${{ number_format($item->unit_core_charge, 2) }}</td>
                                <td class="text-end fw-bold">${{ number_format($item->line_total, 2) }}</td>
                                <td class="text-center">
                                    {{-- Inventory Allocation/Check (Inventory Feature) --}}
                                    @if ($item->is_allocated)
                                        <span class="badge bg-success">Allocated</span>
                                    @elseif ($item->product->stock_level >= $item->quantity)
                                        <span class="badge bg-success">In Stock ({{ $item->product->stock_level }})</span>
                                    @else
                                        <span class="badge bg-danger">Backorder ({{ $item->quantity - $item->product->stock_level }} needed)</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- B. CUSTOMER & SHIPPING INFO --}}
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-user-circle me-2"></i> Customer & Shipping Information
                </div>
                <div class="card-body row">
                    <div class="col-md-6">
                        <h5>Customer Details</h5>
                        <p class="mb-1"><strong>Name:</strong> {{ $order->customer_name }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ $order->customer_email }}</p>
                        <p class="mb-1"><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                    </div>
                    <div class="col-md-6 border-start">
                        <h5>Shipping Address</h5>
                        <p class="mb-1">{{ $order->shippingAddress->street_address }}</p>
                        <p class="mb-1">{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state_province }} {{ $order->shippingAddress->postal_code }}</p>
                        <p class="mb-1">Country: {{ $order->shippingAddress->country }}</p>
                        @if ($order->customer_vehicle)
                            <p class="small mt-2 text-info">Vehicle: **{{ $order->customer_vehicle }}**</p>
                        @endif
                    </div>
                </div>
            </div>
            
        </div>

        {{-- RIGHT COLUMN: ACTIONS AND SUMMARY --}}
        <div class="col-lg-4">
            
            {{-- C. ORDER ACTIONS --}}
            <div class="card mb-4 sticky-top">
                <div class="card-header bg-warning text-dark fw-bold">
                    <i class="fas fa-clipboard-check me-2"></i> Fulfillment & Status Update
                </div>
                <div class="card-body">
                    
                    {{-- Status Dropdown --}}
                    <form action="{{ route('admin.orders.update.status', $order->id) }}" method="POST" class="mb-3">
                        @csrf
                        @method('PUT')
                        <label for="order-status" class="form-label">Update Status:</label>
                        <select name="status" id="order-status" class="form-select mb-2">
                            <option value="pending" @if($order->status === 'pending') selected @endif>Pending</option>
                            <option value="processing" @if($order->status === 'processing') selected @endif>Processing</option>
                            <option value="shipped" @if($order->status === 'shipped') selected @endif>Shipped</option>
                            <option value="delivered" @if($order->status === 'delivered') selected @endif>Delivered</option>
                            <option value="returned" @if($order->status === 'returned') selected @endif>Returned</option>
                            <option value="cancelled" @if($order->status === 'cancelled') selected @endif>Cancelled</option>
                        </select>
                        <button type="submit" class="btn btn-primary w-100">Update</button>
                    </form>

                    <hr>

                    {{-- Shipping & Tracking (Carrier Integration Feature) --}}
                    @if ($order->status !== 'shipped' && $order->status !== 'delivered')
                        <form action="{{ route('admin.orders.update.shipping', $order->id) }}" method="POST">
                            @csrf
                            <h6 class="mb-2">Shipment Details:</h6>
                            <label for="tracking-number" class="form-label small">Tracking Number:</label>
                            <input type="text" name="tracking_number" id="tracking-number" class="form-control form-control-sm mb-2" value="{{ $order->tracking_number }}">
                            <label for="carrier" class="form-label small">Carrier (e.g., DHL, FedEx):</label>
                            <input type="text" name="carrier" id="carrier" class="form-control form-control-sm mb-3" value="{{ $order->carrier }}">
                            <button type="submit" class="btn btn-success w-100"><i class="fas fa-truck me-1"></i> Generate Label & Ship</button>
                        </form>
                    @else
                        <h6 class="mb-2">Shipment Details:</h6>
                        <p class="small mb-1">Carrier: **{{ $order->carrier }}**</p>
                        <p class="small">Tracking: <a href="{{ $order->tracking_url }}" target="_blank">{{ $order->tracking_number }}</a></p>
                    @endif

                </div>
            </div>
            
            {{-- D. FINANCIAL SUMMARY --}}
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-dollar-sign me-2"></i> Financial Summary
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-1"><span>Subtotal:</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
                    <div class="d-flex justify-content-between mb-1"><span>Shipping:</span><span>${{ number_format($order->shipping_cost, 2) }}</span></div>
                    <div class="d-flex justify-content-between mb-1 text-warning"><span>Total Core Charges:</span><span>+${{ number_format($order->total_core_charges, 2) }}</span></div>
                    <div class="d-flex justify-content-between mb-1 text-danger"><span>Discount/Coupon:</span><span>-${{ number_format($order->discount, 2) }}</span></div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5"><span>GRAND TOTAL:</span><span>${{ number_format($order->grand_total, 2) }}</span></div>
                    
                    @if ($order->payment_method === 'mpesa')
                        <div class="alert alert-success mt-3 p-2 small">
                            Mpesa Txn ID: **{{ $order->mpesa_txn_id }}**
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    {{-- 3. ORDER HISTORY / LOG (Audit Trail Feature) --}}
    <div class="card mt-4">
        <div class="card-header">
            <i class="fas fa-history me-2"></i> Order History & Audit Log
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush small">
                @foreach ($order->history as $log)
                    <li class="list-group-item">
                        <span class="text-muted me-2">{{ $log->created_at->format('M d, H:i') }}</span>
                        <strong>{{ $log->user->name ?? 'System' }}:</strong> {{ $log->description }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

</div>

@endsection