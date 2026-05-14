@extends('layouts.admin')

@section('title', 'Order Management & Fulfillment')
@section('description', 'Batch process orders, update statuses, and prepare shipping labels for multiple orders.')

@section('content')

<div class="order-batch-management">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Order Processing Queue</h2>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn btn-warning">
                <i class="fas fa-hourglass-start me-1"></i> View Pending Orders
            </a>
        </div>
    </div>

    {{-- ORDER STATUS FILTERS --}}
    @include('admin.partials.order-filter-tabs', ['statusCounts' => $statusCounts])

    <form id="bulk-order-form" action="{{ route('admin.orders.bulk-action') }}" method="POST">
        @csrf

        {{-- BULK ACTION BAR --}}
        <div class="card p-3 mb-4 shadow-sm bg-light d-flex flex-row align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <select name="bulk_action" id="bulk-action-select" class="form-select w-auto" disabled>
                    <option value="">Bulk Action...</option>
                    <option value="process">Set to Processing</option>
                    <option value="ship">Prepare Shipping Labels (Batch)</option>
                    <option value="cancel">Cancel Selected Orders</option>
                    <option value="export">Export to CSV</option>
                </select>

                <button type="submit" class="btn btn-primary" id="apply-bulk-btn" disabled>
                    Apply (<span id="selected-count">0</span>)
                </button>
            </div>

            <p class="mb-0 small text-muted">
                Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} orders.
            </p>
        </div>

        {{-- ORDER TABLE --}}
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 20px;"><input type="checkbox" id="select-all-orders"></th>
                        <th>Order # / Date</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Payment / PO</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>
                                <input type="checkbox" name="selected_orders[]" value="{{ $order->id }}" class="order-checkbox">
                            </td>

                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="fw-bold">
                                    #{{ $order->order_number }}
                                </a>
                                <p class="small text-muted mb-0">{{ $order->created_at->format('Y-m-d') }}</p>
                            </td>

                            <td>
                                {{ $order->customer_name }}
                                @if ($order->is_b2b_order)
                                    <span class="badge bg-info ms-1">B2B</span>
                                @endif
                            </td>

                            <td class="fw-bold">
                                ${{ number_format($order->grand_total, 2) }}
                            </td>

                            <td>
                                {{ $order->payment_method }}
                                @if ($order->po_number)
                                    <p class="small text-info mb-0">PO: {{ $order->po_number }}</p>
                                @endif
                            </td>

                            <td class="text-center">
                                @include('admin.partials.order-status-badge', ['status' => $order->status])
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                    Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No orders found matching the current criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $orders->links() }}
        </div>

    </form>
</div>

@endsection


@section('scripts')
<script>
    $(document).ready(function() {
        const $selectAll = $('#select-all-orders');
        const $checkboxes = $('.order-checkbox');
        const $bulkActionSelect = $('#bulk-action-select');
        const $applyBulkBtn = $('#apply-bulk-btn');
        const $selectedCount = $('#selected-count');

        function updateBulkActions() {
            const checkedCount = $checkboxes.filter(':checked').length;
            const disabled = checkedCount === 0;

            $bulkActionSelect.prop('disabled', disabled);
            $applyBulkBtn.prop('disabled', disabled);
            $selectedCount.text(checkedCount);
        }

        $selectAll.on('change', function() {
            $checkboxes.prop('checked', $(this).prop('checked'));
            updateBulkActions();
        });

        $checkboxes.on('change', function() {
            if (!$(this).prop('checked')) {
                $selectAll.prop('checked', false);
            }
            updateBulkActions();
        });

        $('#bulk-order-form').on('submit', function(e) {
            const action = $bulkActionSelect.val();
            const count = $selectedCount.text();
            let message = '';

            if (action === 'cancel') {
                message = `WARNING: Are you sure you want to CANCEL ${count} orders?`;
            } 
            else if (action === 'ship') {
                message = `Proceed with BATCH SHIPPING for ${count} orders?`;
            }

            if (message && !confirm(message)) {
                e.preventDefault();
            }
        });

        updateBulkActions();
    });
</script>
@endsection
