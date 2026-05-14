<?php
// Start session
session_start();

// Include database connection
require_once "../config.php";

// Check if the user is logged in (optional for catalog viewing, but good for cart/checkout)
if(!isset($_SESSION["loggedin"]) || $_SESSION["user_type"] !== 'customer'){
    // Allow non-logged in users to browse, but guide them to log in.
    $is_logged_in = false;
} else {
    $is_logged_in = true;
}

// --- 1. Handle Search and Filtering ---
$search_term = $_GET['search'] ?? '';
$category_filter = $_GET['category'] ?? '';

$where_clauses = ["stock > 0"]; // Only show products in stock

if (!empty($search_term)) {
    // Add WHERE clause for searching by product name
    $where_clauses[] = "name LIKE '%" . $conn->real_escape_string($search_term) . "%'";
}

if (!empty($category_filter) && in_array($category_filter, ['Car', 'Motorbike'])) {
    // Add WHERE clause for category filtering
    $where_clauses[] = "category = '" . $conn->real_escape_string($category_filter) . "'";
}

// Combine all clauses
$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(' AND ', $where_clauses) : "";

// --- 2. Fetch Products ---
$products = [];
$sql_select = "SELECT product_id, name, category, description, price, stock, image_path FROM products $where_sql ORDER BY name ASC";
$result = $conn->query($sql_select);

if ($result) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $result->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Spare Parts Catalog</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .navbar { background-color: #007bff; overflow: hidden; color: white; padding: 10px 20px;}
        .navbar a { float: left; display: block; color: white; text-align: center; padding: 14px 20px; text-decoration: none; }
        .navbar .right-links { float: right; }
        .container { max-width: 1200px; margin: 30px auto; padding: 20px; }
        h2 { color: #333; border-bottom: 2px solid #ccc; padding-bottom: 10px; }
        
        /* Search/Filter */
        .search-form { background-color: white; padding: 15px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .search-form input[type="text"], .search-form select, .search-form button { padding: 10px; margin-right: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .search-form button { background-color: #28a745; color: white; cursor: pointer; border: none; }
        .search-form button:hover { background-color: #1e7e34; }

        /* Product Grid */
        .product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .product-card { background: white; padding: 15px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
        .product-card img { max-width: 100%; height: 200px; object-fit: cover; border-radius: 4px; margin-bottom: 10px; }
        .product-card h3 { font-size: 1.2em; margin: 10px 0; }
        .product-card p.price { color: #dc3545; font-size: 1.5em; font-weight: bold; margin: 5px 0; }
        .product-card .category { font-size: 0.9em; color: #6c757d; margin-bottom: 10px; }
        .product-card button { background-color: #ffc107; color: #333; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .product-card button:hover { background-color: #e0a800; }
    </style>
</head>
<body>

<div class="navbar">
    <a href="../index.php">Home</a>
    <a href="catalog.php">Catalog</a>
    <a href="cart.php">🛒 Cart</a>
    <div class="right-links">
        <?php if ($is_logged_in): ?>
            <a href="track_order.php">Track Orders</a>
            <a href="../logout.php">Logout (<?php echo htmlspecialchars($_SESSION["full_name"]); ?>)</a>
        <?php else: ?>
            <a href="../index.php">Login / Register</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <h2>Spare Parts Catalog</h2>

    <form class="search-form" action="catalog.php" method="GET">
        <input type="text" name="search" placeholder="Search by name..." value="<?php echo htmlspecialchars($search_term); ?>">
        
        <select name="category">
            <option value="">All Categories</option>
            <option value="Car" <?php if($category_filter == 'Car') echo 'selected'; ?>>Car Parts</option>
            <option value="Motorbike" <?php if($category_filter == 'Motorbike') echo 'selected'; ?>>Motorbike Parts</option>
        </select>
        
        <button type="submit">Search / Filter</button>
        <?php if (!empty($search_term) || !empty($category_filter)): ?>
            <a href="catalog.php" style="margin-left: 10px;">Clear Filter</a>
        <?php endif; ?>
    </form>
    
    <div class="product-grid">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $product): ?>
            <div class="product-card">
                <?php $img_src = !empty($product['image_path']) ? "../" . htmlspecialchars($product['image_path']) : "../assets/images/placeholder.png"; ?>
                <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                
                <p class="category"><?php echo htmlspecialchars($product['category']); ?> Part</p>
                <h3><a href="view_product.php?id=<?php echo $product['product_id']; ?>"><?php echo htmlspecialchars($product['name']); ?></a></h3>
                
                <p class="price">Ksh **<?php echo number_format($product['price'], 2); ?>**</p>
                <p style="font-size: 0.85em; color: green;">In Stock: <?php echo $product['stock']; ?></p>
                
                <?php if ($is_logged_in): ?>
                    <button onclick="addToCart(<?php echo $product['product_id']; ?>)">Add to Cart</button>
                <?php else: ?>
                    <button disabled title="Login to add to cart">Login to Buy</button>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="grid-column: 1 / -1; text-align: center;">No spare parts match your criteria or are currently in stock.</p>
        <?php endif; ?>
    </div>

</div>

<script>
    function addToCart(productId) {
        // In a real application, this would use AJAX to call a PHP script
        // like 'add_to_cart_logic.php' to update the session cart variable.
        alert('Product ID ' + productId + ' added to cart! (Functionality to be implemented in cart.php)');
        // Redirect to cart or update cart counter
        // window.location.href = 'cart.php'; 
    }
</script>
</body>
</html>