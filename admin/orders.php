<?php
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || ($_SESSION["user_type"] ?? '') !== 'admin') {
    header("location: ../index.php");
    exit;
}

require_once __DIR__ . '/../config.php';

$actionMessage = '';

// Helpers
function h($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// Status update handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)($_POST['order_id'] ?? 0);
    $new_status = $_POST['order_status'] ?? '';

    $allowed = ['Pending', 'Confirmed', 'Shipped', 'Delivered'];
    if (!in_array($new_status, $allowed, true) || $order_id <= 0) {
        $actionMessage = 'Invalid status update request.';
    } else {
        $stmt = $conn->prepare('UPDATE orders SET order_status = ? WHERE order_id = ?');
        if ($stmt) {
            $stmt->bind_param('si', $new_status, $order_id);
            if ($stmt->execute()) {
                $actionMessage = 'Order status updated successfully.';
            } else {
                $actionMessage = 'Failed to update order status.';
            }
            $stmt->close();
        } else {
            $actionMessage = 'Database error preparing status update.';
        }
    }
}

$statusFilter = $_GET['status'] ?? '';
if (!in_array($statusFilter, ['Pending', 'Confirmed', 'Shipped', 'Delivered', ''], true)) {
    $statusFilter = '';
}

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$whereSql = '';
$params = [];
$types = '';

if ($statusFilter !== '') {
    $whereSql = ' WHERE order_status = ?';
    $types .= 's';
    $params[] = $statusFilter;
}

// Total count
$countSql = 'SELECT COUNT(*) FROM orders' . $whereSql;
$countStmt = $conn->prepare($countSql);
$totalOrders = 0;
if ($countStmt) {
    if (!empty($types)) {
        $countStmt->bind_param($types, ...$params);
    }
    $countStmt->execute();
    $countStmt->bind_result($totalOrders);
    $countStmt->fetch();
    $countStmt->close();
}

$totalPages = max(1, (int)ceil($totalOrders / $perPage));
if ($page > $totalPages) $page = $totalPages;

// List orders
$listSql = 'SELECT order_id, user_id, order_date, total_amount, payment_method, order_status
            FROM orders' . $whereSql .
           ' ORDER BY order_id DESC LIMIT ?, ?';

$listStmt = $conn->prepare($listSql);
$orders = [];
if ($listStmt) {
    $bindTypes = $types . 'ii';
    $bindParams = $params;
    $bindParams[] = $offset;
    $bindParams[] = $perPage;

    $listStmt->bind_param($bindTypes, ...$bindParams);
    $listStmt->execute();
    $res = $listStmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $orders[] = $row;
    }
    $listStmt->close();
}

// If a specific order is selected, load its details
$selectedOrderId = (int)($_GET['order_id'] ?? 0);
$selectedOrder = null;
$orderItems = [];

if ($selectedOrderId > 0) {
    $sqlOrder = 'SELECT o.order_id, o.user_id, o.order_date, o.total_amount, o.payment_method, o.order_status,
                         u.full_name, u.email, u.phone_number
                  FROM orders o
                  JOIN users u ON u.user_id = o.user_id
                  WHERE o.order_id = ?';

    $stmtOrder = $conn->prepare($sqlOrder);
    if ($stmtOrder) {
        $stmtOrder->bind_param('i', $selectedOrderId);
        $stmtOrder->execute();
        $resOrder = $stmtOrder->get_result();
        $selectedOrder = $resOrder ? $resOrder->fetch_assoc() : null;
        $stmtOrder->close();
    }

    $sqlItems = 'SELECT od.detail_id, od.product_id, od.quantity, od.price_at_order,
                        p.name AS product_name,
                        (od.quantity * od.price_at_order) AS line_total
                 FROM order_details od
                 JOIN products p ON p.product_id = od.product_id
                 WHERE od.order_id = ?';

    $stmtItems = $conn->prepare($sqlItems);
    if ($stmtItems) {
        $stmtItems->bind_param('i', $selectedOrderId);
        $stmtItems->execute();
        $resItems = $stmtItems->get_result();
        while ($row = $resItems->fetch_assoc()) {
            $orderItems[] = $row;
        }
        $stmtItems->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Orders</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .header { background-color: #343a40; color: white; padding: 15px; text-align: center; }
        .header a { color: white; text-decoration: none; margin-left: 20px; font-weight: bold; }
        .container { max-width: 1400px; margin: 30px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { border-bottom: 2px solid #007bff; padding-bottom: 10px; color: #333; }
        .message { padding: 10px; margin-bottom: 20px; border-radius: 5px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .filters { display: flex; gap: 10px; flex-wrap: wrap; margin: 15px 0; }
        .filters a { text-decoration: none; padding: 8px 12px; border-radius: 6px; border: 1px solid #ddd; color: #333; }
        .filters a.active { background: #007bff; border-color: #007bff; color: #fff; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .two-col { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 20px; align-items: start; }
        @media (max-width: 1100px) { .two-col { grid-template-columns: 1fr; } }
        .btn { display: inline-block; padding: 8px 12px; border-radius: 6px; text-decoration: none; border: 1px solid #ddd; background: #fff; color: #333; }
        .btn-primary { background: #007bff; border-color: #007bff; color: #fff; }
        .btn-success { background: #28a745; border-color: #28a745; color: #fff; }
        .badge { display:inline-block; padding: 3px 8px; border-radius: 999px; font-size: 12px; }
        .badge-pending { background: #ffeeba; color: #856404; border: 1px solid #ffeeba; }
        .badge-confirmed { background: #cce5ff; color: #004085; border: 1px solid #cce5ff; }
        .badge-shipped { background: #d4edda; color: #155724; border: 1px solid #d4edda; }
        .badge-delivered { background: #c3e6cb; color: #155724; border: 1px solid #c3e6cb; }
        .pagination { display:flex; gap:8px; justify-content:center; margin-top: 15px; flex-wrap: wrap; }
        .pagination a { text-decoration:none; padding: 6px 10px; border: 1px solid #ddd; border-radius: 6px; color:#333; background:#fff; }
        .pagination a.active { background:#007bff; border-color:#007bff; color:#fff; }
        .card { border: 1px solid #eee; border-radius: 8px; padding: 15px; background: #fafafa; }
        .card h3 { margin-top:0; }
        select, input[type=number] { padding: 8px; border-radius: 6px; border: 1px solid #ddd; }
        .status-form select { width: 100%; }
        .status-form button { width: 100%; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🛒 Orders</h1>
        <a href="dashboard.php">← Back to Dashboard</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="container">
        <?php if (!empty($actionMessage)): ?>
            <div class="message"><?php echo h($actionMessage); ?></div>
        <?php endif; ?>

        <h2>Order List</h2>

        <div class="filters">
            <?php
                $statuses = ['' => 'All', 'Pending' => 'Pending', 'Confirmed' => 'Confirmed', 'Shipped' => 'Shipped', 'Delivered' => 'Delivered'];
                foreach ($statuses as $key => $label):
                    $url = 'orders.php' . ($key !== '' ? ('?status=' . urlencode($key)) : (''));
                    $active = ($statusFilter === $key);
                    ?>
                    <a class="<?php echo $active ? 'active' : ''; ?>" href="<?php echo h($url); ?>"><?php echo h($label); ?></a>
                <?php endforeach; ?>
        </div>

        <div class="two-col">
            <div>
                <table>
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($orders) === 0): ?>
                            <tr><td colspan="6" style="text-align:center; padding:20px;">No orders found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($orders as $o): ?>
                                <?php
                                    $badgeClass = 'badge-pending';
                                    if ($o['order_status'] === 'Confirmed') $badgeClass = 'badge-confirmed';
                                    if ($o['order_status'] === 'Shipped') $badgeClass = 'badge-shipped';
                                    if ($o['order_status'] === 'Delivered') $badgeClass = 'badge-delivered';
                                ?>
                                <tr>
                                    <td>#<?php echo (int)$o['order_id']; ?></td>
                                    <td><?php echo h($o['order_date']); ?></td>
                                    <td>Ksh <?php echo number_format((float)$o['total_amount'], 2); ?></td>
                                    <td><?php echo h($o['payment_method']); ?></td>
                                    <td><span class="badge <?php echo $badgeClass; ?>"><?php echo h($o['order_status']); ?></span></td>
                                    <td>
                                        <a class="btn btn-primary" href="orders.php<?php
                                            $q = [];
                                            if ($statusFilter !== '') $q[] = 'status=' . urlencode($statusFilter);
                                            $q[] = 'order_id=' . (int)$o['order_id'];
                                            $q[] = 'page=' . (int)$page;
                                            echo (count($q) ? ('?' . implode('&', $q)) : '');
                                        ?>">View</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

                <div class="pagination">
                    <?php
                        $baseQuery = [];
                        if ($statusFilter !== '') $baseQuery[] = 'status=' . urlencode($statusFilter);
                        if ($selectedOrderId > 0) $baseQuery[] = 'order_id=' . (int)$selectedOrderId;
                        $base = (count($baseQuery) ? ('?' . implode('&', $baseQuery)) : '?');

                        for ($p = 1; $p <= $totalPages; $p++):
                            $active = $p === $page;
                            $queryParts = $baseQuery;
                            $queryParts[] = 'page=' . $p;
                            $url = 'orders.php' . (count($queryParts) ? ('?' . implode('&', $queryParts)) : '');
                            ?>
                            <a class="<?php echo $active ? 'active' : ''; ?>" href="<?php echo h($url); ?>"><?php echo (int)$p; ?></a>
                        <?php endfor; ?>
                </div>
            </div>

            <div>
                <div class="card">
                    <h3>Order Details</h3>
                    <?php if ($selectedOrderId <= 0): ?>
                        <p>Select an order from the list to view details.</p>
                    <?php elseif ($selectedOrder === null): ?>
                        <p>Order not found.</p>
                    <?php else: ?>
                        <p><strong>Order #:</strong> #<?php echo (int)$selectedOrder['order_id']; ?></p>
                        <p><strong>Customer:</strong> <?php echo h($selectedOrder['full_name']); ?></p>
                        <p><strong>Email:</strong> <?php echo h($selectedOrder['email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo h($selectedOrder['phone_number']); ?></p>
                        <p><strong>Date:</strong> <?php echo h($selectedOrder['order_date']); ?></p>
                        <p><strong>Total:</strong> Ksh <?php echo number_format((float)$selectedOrder['total_amount'], 2); ?></p>
                        <p><strong>Payment:</strong> <?php echo h($selectedOrder['payment_method']); ?></p>

                        <hr style="border:none;border-top:1px solid #ddd; margin: 15px 0;" />

                        <div class="status-form">
                            <form method="POST">
                                <input type="hidden" name="order_id" value="<?php echo (int)$selectedOrder['order_id']; ?>">
                                <label for="order_status"><strong>Update Status</strong></label>
                                <select name="order_status" id="order_status">
                                    <?php
                                        $allowed = ['Pending', 'Confirmed', 'Shipped', 'Delivered'];
                                        foreach ($allowed as $st):
                                            $sel = ($selectedOrder['order_status'] === $st) ? 'selected' : '';
                                            ?>
                                            <option value="<?php echo h($st); ?>" <?php echo $sel; ?>><?php echo h($st); ?></option>
                                        <?php endforeach; ?>
                                </select>
                                <button class="btn btn-success" type="submit" name="update_status" value="1">Save Status</button>
                            </form>
                        </div>
                    <?php endif; ?>

                    <?php if ($selectedOrderId > 0 && $selectedOrder !== null): ?>
                        <hr style="border:none;border-top:1px solid #ddd; margin: 15px 0;" />
                        <h3 style="margin-bottom:10px;">Items</h3>
                        <?php if (count($orderItems) === 0): ?>
                            <p>No items in this order.</p>
                        <?php else: ?>
                            <table style="border-collapse:collapse;">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Unit</th>
                                        <th>Line Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orderItems as $it): ?>
                                        <tr>
                                            <td><?php echo h($it['product_name']); ?></td>
                                            <td><?php echo (int)$it['quantity']; ?></td>
                                            <td>Ksh <?php echo number_format((float)$it['price_at_order'], 2); ?></td>
                                            <td>Ksh <?php echo number_format((float)$it['line_total'], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

