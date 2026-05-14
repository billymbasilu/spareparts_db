<?php
// Start session
session_start();

// Include database connection
require_once "../config.php";

// Check if the user is logged in and is an admin, otherwise redirect to login
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] !== 'admin'){
    header("location: ../index.php");
    exit;
}

// --- 1. Fetch Dashboard Statistics ---
$total_orders = 0;
$total_sales = 0.00;
$low_stock_count = 0;

// Query 1: Total Orders
if ($result = $conn->query("SELECT COUNT(order_id) FROM orders")) {
    $total_orders = $result->fetch_row()[0];
    $result->close();
}

// Query 2: Total Sales (Assuming 'Delivered' orders count as sales)
if ($result = $conn->query("SELECT SUM(total_amount) FROM orders WHERE order_status = 'Delivered'")) {
    $total_sales = $result->fetch_row()[0] ?? 0.00;
    $result->close();
}

// Query 3: Low Stock Count (e.g., stock less than 10)
if ($result = $conn->query("SELECT COUNT(product_id) FROM products WHERE stock < 10")) {
    $low_stock_count = $result->fetch_row()[0];
    $result->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Spare Parts</title>
    <style>
        /* Simple styling for the dashboard */
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .header { background-color: #007bff; color: white; padding: 15px; text-align: center; }
        .header a { color: white; text-decoration: none; margin-left: 20px; font-weight: bold; }
        .container { max-width: 1200px; margin: 30px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { border-bottom: 2px solid #007bff; padding-bottom: 10px; color: #333; }
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background-color: #fff; padding: 20px; border-radius: 8px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .stat-card h3 { color: #007bff; margin: 0 0 10px 0; }
        .stat-card p { font-size: 2em; font-weight: bold; margin: 0; }
        .nav-links a { display: inline-block; background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 15px; }
        .nav-links a:hover { background-color: #1e7e34; }
    </style>
</head>
<body>

<div class="header">
    <h1>⚙️ Admin Panel</h1>
    <p>Welcome, **<?php echo htmlspecialchars($_SESSION["full_name"]); ?>**! 
    <a href="../logout.php">Logout</a></p>
</div>

<div class="container">
    <h2>Dashboard Overview</h2>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Orders</h3>
            <p><?php echo $total_orders; ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Sales (Delivered)</h3>
            <p>Ksh **<?php echo number_format($total_sales, 2); ?>**</p>
        </div>
        <div class="stat-card" style="background-color: <?php echo ($low_stock_count > 0) ? '#f8d7da' : '#d4edda'; ?>;">
            <h3>Low Stock Alerts ( < 10 )</h3>
            <p style="color: <?php echo ($low_stock_count > 0) ? '#721c24' : '#155724'; ?>;"><?php echo $low_stock_count; ?></p>
        </div>
    </div>
    

    <h2>Management Tools</h2>
    <div class="nav-links">
        <a href="inventory.php">📦 Manage Inventory</a>
        <a href="orders.php">🛒 View & Update Orders</a>
        <a href="users.php">👤 Manage Users</a>
        <a href="orders.php">📈 Sales Reports</a>
    </div>
    
    <hr style="margin-top: 30px;">
    <p>Use the links above to manage inventory, update prices, and process customer orders.</p>

</div>

</body>
</html>