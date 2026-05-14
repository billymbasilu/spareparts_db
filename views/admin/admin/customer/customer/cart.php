<?php
// Start session
session_start();

// Include database connection
require_once "../config.php";

// Ensure the cart session variable is initialized
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = "";

// --- A. Handle Cart Actions (Add, Update, Remove) ---

// 1. Add/Update Item (Used by AJAX from catalog.php or directly in this file)
if (isset($_POST['action']) && $_POST['action'] === 'add' && isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    // Fetch product details (price and stock) from DB
    $sql = "SELECT name, price, stock FROM products WHERE product_id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($product = $result->fetch_assoc()) {
            
            // Check if product is already in cart
            if (isset($_SESSION['cart'][$product_id])) {
                // If adding from catalog, increment quantity. If updating from cart, set it.
                $new_qty = $_SESSION['cart'][$product_id]['quantity'] + $quantity;
            } else {
                $new_qty = $quantity;
            }

            // Check against stock limit
            if ($new_qty <= $product['stock']) {
                $_SESSION['cart'][$product_id] = [
                    'product_id' => $product_id,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $new_qty,
                    'stock' => $product['stock']
                ];
                $message = "Item added/updated successfully!";
            } else {
                $message = "Error: Cannot add $quantity more. Only " . $product['stock'] . " available in stock.";
            }
        } else {
            $message = "Error: Product not found.";
        }
        $stmt->close();
    }
    
    // If this was an AJAX request, just output the message and stop
    if (isset($_POST['is_ajax'])) {
        echo json_encode(['success' => true, 'message' => $message]);
        exit;
    }
}

// 2. Remove Item
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $product_id_to_remove = intval($_GET['id']);
    if (isset($_SESSION['cart'][$product_id_to_remove])) {
        unset($_SESSION['cart'][$product_id_to_remove]);
        $message = "Item removed from cart.";
    }
    // Redirect to clean the URL
    header("location: cart.php");
    exit;
}

// 3. Update Quantity from Cart View
if (isset($_POST['action']) && $_POST['action'] === 'update_cart' && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $product_id = intval($id);
        $quantity = intval($qty);

        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
            continue;
        }

        // Re-check stock for updated quantity
        if (isset($_SESSION['cart'][$product_id])) {
             // We need to fetch the current stock again to be sure
             $sql = "SELECT stock FROM products WHERE product_id = ?";
             if ($stmt = $conn->prepare($sql)) {
                 $stmt->bind_param("i", $product_id);
                 $stmt->execute();
                 $result = $stmt->get_result();
                 $product_stock = $result->fetch_assoc()['stock'];
                 $stmt->close();

                 if ($quantity <= $product_stock) {
                     $_SESSION['cart'][$product_id]['quantity'] = $quantity;
                 } else {
                     $_SESSION['cart'][$product_id]['quantity'] = $product_stock; // Set to max available
                     $message = "Warning: Quantity for one or more items was adjusted due to low stock.";
                 }
             }
        }
    }
    $message = empty($message) ? "Cart updated successfully." : $message;
    // Redirect to clean the URL
    header("location: cart.php");
    exit;
}

$conn->close();

// --- B. Cart Display Calculation ---
$cart_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_total += $item['price'] * $item['quantity'];
}

$is_logged_in = isset($_SESSION["loggedin"]) && $_SESSION["user_type"] === 'customer';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .navbar { background-color: #007bff; overflow: hidden; color: white; padding: 10px 20px;}
        .navbar a { float: left; display: block; color: white; text-align: center; padding: 14px 20px; text-decoration: none; }
        .navbar .right-links { float: right; }
        .container { max-width: 1000px; margin: 30px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #333; border-bottom: 2px solid #ccc; padding-bottom: 10px; }
        .message { padding: 10px; margin-bottom: 20px; border-radius: 5px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error-message { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        .cart-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .cart-table th, .cart-table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        .cart-table th { background-color: #f2f2f2; }
        .cart-table input[type="number"] { width: 60px; padding: 5px; text-align: center; }
        
        .totals { float: right; margin-top: 20px; width: 300px; background: #f9f9f9; padding: 15px; border-radius: 5px; }
        .totals p { display: flex; justify-content: space-between; font-size: 1.2em; }
        .totals .grand-total { font-size: 1.5em; font-weight: bold; color: #dc3545; border-top: 1px solid #ccc; padding-top: 10px; margin-top: 10px; }
        
        .checkout-btn { display: block; width: 100%; padding: 15px; background-color: #28a745; color: white; text-align: center; text-decoration: none; border: none; border-radius: 5px; font-size: 1.2em; margin-top: 20px; cursor: pointer; }
        .checkout-btn:hover { background-color: #1e7e34; }
        .update-btn { padding: 8px 15px; background-color: #ffc107; border: none; border-radius: 4px; cursor: pointer; margin-left: 10px;}
        .remove-btn { color: #dc3545; text-decoration: none; font-size: 0.9em; }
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
            <a href="../logout.php">Logout</a>
        <?php else: ?>
            <a href="../index.php">Login / Register</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <h2>Your Shopping Cart</h2>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo strpos($message, 'Error') !== false || strpos($message, 'Warning') !== false ? 'error-message' : ''; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['cart'])): ?>
        <form action="cart.php" method="POST">
            <input type="hidden" name="action" value="update_cart">
            
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price (Ksh)</th>
                        <th>Quantity</th>
                        <th>Subtotal (Ksh)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                    <tr>
                        <td>
                            <a href="view_product.php?id=<?php echo $id; ?>"><?php echo htmlspecialchars($item['name']); ?></a>
                        </td>
                        <td><?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <input type="number" 
                                   name="quantities[<?php echo $id; ?>]" 
                                   value="<?php echo $item['quantity']; ?>" 
                                   min="1" 
                                   max="<?php echo $item['stock']; ?>" 
                                   required>
                        </td>
                        <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        <td>
                            <a href="cart.php?action=remove&id=<?php echo $id; ?>" class="remove-btn">Remove</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <button type="submit" class="update-btn">Update Cart</button>
        </form>

        <div class="totals">
            <p>Subtotal: <span>Ksh <?php echo number_format($cart_total, 2); ?></span></p>
            <p class="grand-total">Total: <span>Ksh <?php echo number_format($cart_total, 2); ?></span></p>

            <?php if ($is_logged_in): ?>
                <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
            <?php else: ?>
                <a href="../index.php" class="checkout-btn" style="background-color: #dc3545;">Login to Checkout</a>
                <p style="text-align: center; font-size: 0.9em; margin-top: 10px;">You must be logged in to place an order.</p>
            <?php endif; ?>
        </div>
        
        <div style="clear: both;"></div>

    <?php else: ?>
        <p>Your cart is empty. <a href="catalog.php">Start shopping now!</a></p>
    <?php endif; ?>

</div>

<script>
    function addToCart(productId) {
        let quantity = 1; // Default quantity when clicking from catalog
        
        if (!<?php echo json_encode($is_logged_in); ?>) {
            alert("Please log in to add items to your cart.");
            window.location.href = '../index.php';
            return;
        }

        fetch('cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=add&product_id=${productId}&quantity=${quantity}&is_ajax=1`
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            // Optionally update a cart counter on the navbar here
        })
        .catch(error => {
            console.error('Error adding to cart:', error);
            alert('Failed to add item to cart due to a server error.');
        });
    }
</script>
</body>
</html>