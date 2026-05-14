<?php
// Start session
session_start();

// Include database connection
require_once "../config.php";

// Check if the user is logged in and is an admin
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] !== 'admin'){
    header("location: ../index.php");
    exit;
}

$message = "";

// --- A. Handle Product Adding ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    
    $name = trim($_POST['name']);
    $category = $_POST['category'];
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $image_path = null;

    // --- Image Upload Logic ---
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $target_dir = "../assets/images/";
        $file_extension = pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION);
        // Create a unique name for the file to prevent overwrite
        $new_file_name = uniqid() . "." . $file_extension;
        $target_file = $target_dir . $new_file_name;
        $image_path = "assets/images/" . $new_file_name; // Path stored in DB

        // Check if file is an actual image
        $check = getimagesize($_FILES["product_image"]["tmp_name"]);
        if($check === false) {
            $message = "Error: File is not an image.";
        } 
        // Check file size (e.g., max 5MB)
        else if ($_FILES["product_image"]["size"] > 5000000) {
            $message = "Error: File is too large.";
        }
        // Allow certain file formats
        else if($file_extension != "jpg" && $file_extension != "png" && $file_extension != "jpeg") {
            $message = "Error: Only JPG, JPEG, & PNG files are allowed.";
        }
        // Attempt to move the uploaded file
        else if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
            // File uploaded successfully
        } else {
            $message = "Error uploading file. Check directory permissions.";
            $image_path = null;
        }
    }
    
    // --- Database Insertion ---
    if (empty($message)) {
        $sql = "INSERT INTO products (name, category, description, price, stock, image_path) VALUES (?, ?, ?, ?, ?, ?)";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sssdis", $name, $category, $description, $price, $stock, $image_path);
            
            if ($stmt->execute()) {
                $message = "Product **$name** added successfully!";
            } else {
                $message = "ERROR: Could not add product. " . $stmt->error;
            }
            $stmt->close();
        }
    }
}


// --- B. Handle Product Deletion ---
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $product_id = $_GET['id'];
    
    // 1. Fetch image path to delete file from server
    $sql_fetch = "SELECT image_path FROM products WHERE product_id = ?";
    if ($stmt_fetch = $conn->prepare($sql_fetch)) {
        $stmt_fetch->bind_param("i", $product_id);
        $stmt_fetch->execute();
        $stmt_fetch->bind_result($old_image_path);
        if ($stmt_fetch->fetch() && !empty($old_image_path) && file_exists("../" . $old_image_path)) {
             // Delete the file from the server
            unlink("../" . $old_image_path);
        }
        $stmt_fetch->close();
    }
    
    // 2. Delete from database
    $sql_delete = "DELETE FROM products WHERE product_id = ?";
    if ($stmt = $conn->prepare($sql_delete)) {
        $stmt->bind_param("i", $product_id);
        
        if ($stmt->execute()) {
            $message = "Product ID $product_id deleted successfully!";
        } else {
            $message = "ERROR: Could not delete product. " . $stmt->error;
        }
        $stmt->close();
        // Redirect to clean up URL (avoid form resubmission)
        header("location: manage_products.php");
        exit();
    }
}


// --- C. Fetch All Products for Listing ---
$products = [];
$sql_select_all = "SELECT product_id, name, category, price, stock, image_path FROM products ORDER BY product_id DESC";
$result = $conn->query($sql_select_all);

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
    <title>Manage Products - Spare Parts</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .header { background-color: #343a40; color: white; padding: 15px; text-align: center; }
        .header a { color: white; text-decoration: none; margin-left: 20px; font-weight: bold; }
        .container { max-width: 1400px; margin: 30px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { border-bottom: 2px solid #007bff; padding-bottom: 10px; color: #333; }
        .message { padding: 10px; margin-bottom: 20px; border-radius: 5px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        
        /* Form Styling */
        .add-form input[type="text"], .add-form textarea, .add-form select, .add-form input[type="number"], .add-form input[type="file"] {
            width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }
        .add-form button { background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .add-form button:hover { background-color: #0056b3; }

        /* Table Styling */
        .product-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .product-table th, .product-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .product-table th { background-color: #f2f2f2; }
        .product-table img { max-width: 50px; height: auto; display: block; }
        .action-link { margin-right: 5px; text-decoration: none; padding: 5px 10px; border-radius: 3px; font-size: 0.9em; }
        .edit-btn { background-color: #ffc107; color: #343a40; }
        .delete-btn { background-color: #dc3545; color: white; }
    </style>
</head>
<body>

<div class="header">
    <h1>📦 Product Management (CRUD)</h1>
    <a href="dashboard.php">← Back to Dashboard</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="container">
    
    <?php if (!empty($message)): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <h2>➕ Add New Spare Part</h2>
    <form class="add-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
        
        <input type="text" name="name" placeholder="Product Name (e.g., Spark Plug Set)" required>
        
        <select name="category" required>
            <option value="">-- Select Category --</option>
            <option value="Car">Car</option>
            <option value="Motorbike">Motorbike</option>
        </select>
        
        <textarea name="description" placeholder="Product Description..." rows="3" required></textarea>
        
        <div style="display: flex; gap: 10px;">
            <input type="number" name="price" placeholder="Price (Ksh)" step="0.01" min="0.01" required style="flex: 1;">
            <input type="number" name="stock" placeholder="Stock Quantity" min="0" required style="flex: 1;">
        </div>

        <label for="product_image">Product Image (JPG/PNG max 5MB):</label>
        <input type="file" name="product_image" id="product_image" accept="image/jpeg, image/png" required>
        
        <button type="submit" name="add_product">Add Product</button>
    </form>
    
    <hr>
    
    <h2>📋 Existing Spare Parts (Total: <?php echo count($products); ?>)</h2>
    
    <table class="product-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo $product['product_id']; ?></td>
                    <td>
                        <?php if ($product['image_path']): ?>
                            <img src="<?php echo "../" . htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo htmlspecialchars($product['category']); ?></td>
                    <td>Ksh <?php echo number_format($product['price'], 2); ?></td>
                    <td style="color: <?php echo ($product['stock'] < 10) ? 'red' : 'green'; ?>; font-weight: bold;">
                        <?php echo $product['stock']; ?>
                    </td>
                    <td>
                        <a href="edit_product.php?id=<?php echo $product['product_id']; ?>" class="action-link edit-btn">Edit</a>
                        <a href="manage_products.php?action=delete&id=<?php echo $product['product_id']; ?>" class="action-link delete-btn" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center;">No spare parts found. Add one above!</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>
</body>
</html>