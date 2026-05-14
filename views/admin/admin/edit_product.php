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

$product_id = $name = $category = $description = $price = $stock = $image_path = "";
$message = "";

// --- A. Initial Fetch (GET Request) ---
if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    $product_id = trim($_GET["id"]);
    
    $sql = "SELECT name, category, description, price, stock, image_path FROM products WHERE product_id = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $param_id);
        $param_id = $product_id;
        
        if ($stmt->execute()) {
            $stmt->store_result();
            
            if ($stmt->num_rows == 1) {
                // Bind result variables
                $stmt->bind_result($name, $category, $description, $price, $stock, $image_path);
                $stmt->fetch();
                
            } else {
                // URL doesn't contain valid id. Redirect to manage page.
                header("location: manage_products.php");
                exit();
            }
        } else {
            $message = "Oops! Something went wrong. Please try again later.";
        }
        $stmt->close();
    }
} 
// --- B. Handle Form Submission (POST Request) ---
else if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_product'])) {
    
    // 1. Get updated data from form
    $product_id = $_POST['product_id'];
    $name = trim($_POST['name']);
    $category = $_POST['category'];
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $old_image_path = $_POST['old_image_path']; // Hidden field from the form
    $new_image_path = $old_image_path; // Assume path remains the same unless new file is uploaded

    // 2. --- Image Upload/Replace Logic ---
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $target_dir = "../assets/images/";
        $file_extension = pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION);
        $new_file_name = uniqid() . "." . $file_extension;
        $target_file = $target_dir . $new_file_name;
        $temp_new_image_path = "assets/images/" . $new_file_name;
        
        // Basic Image Validation
        $check = getimagesize($_FILES["product_image"]["tmp_name"]);
        if($check !== false && $_FILES["product_image"]["size"] <= 5000000 && 
           in_array($file_extension, ['jpg', 'png', 'jpeg'])) {
            
            // Attempt to move the new uploaded file
            if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
                
                // Success: Update the image path variable
                $new_image_path = $temp_new_image_path;

                // Delete the old file from the server if it exists
                if (!empty($old_image_path) && file_exists("../" . $old_image_path)) {
                    unlink("../" . $old_image_path);
                }

            } else {
                $message = "Error uploading new file. Reverting to old image.";
            }
        } else {
            $message = "Error: Invalid or oversized image file. Reverting to old image.";
        }
    }

    // 3. --- Database Update ---
    $sql = "UPDATE products SET name=?, category=?, description=?, price=?, stock=?, image_path=? WHERE product_id=?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssdisi", $name, $category, $description, $price, $stock, $new_image_path, $product_id);
        
        if ($stmt->execute()) {
            $message = "Product **$name** updated successfully!";
            // Reset image_path variable for the form display
            $image_path = $new_image_path; 

        } else {
            $message = "ERROR: Could not update product. " . $stmt->error;
        }
        $stmt->close();
    }
}
// If not initial GET with ID, and not a POST, redirect back.
else if(!isset($_GET["id"])) { 
    header("location: manage_products.php");
    exit();
}

// Close connection before rendering HTML
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product - ID: <?php echo $product_id; ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .header { background-color: #343a40; color: white; padding: 15px; text-align: center; }
        .header a { color: white; text-decoration: none; margin-left: 20px; font-weight: bold; }
        .container { max-width: 800px; margin: 30px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { border-bottom: 2px solid #ffc107; padding-bottom: 10px; color: #333; }
        .message { padding: 10px; margin-bottom: 20px; border-radius: 5px; background-color: #ffc107; color: #343a40; border: 1px solid #ffeeba; }
        
        /* Form Styling */
        .edit-form label { display: block; margin-top: 10px; font-weight: bold; }
        .edit-form input[type="text"], .edit-form textarea, .edit-form select, .edit-form input[type="number"] {
            width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }
        .edit-form input[type="file"] { padding-top: 5px; }
        .edit-form button { background-color: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .edit-form button:hover { background-color: #1e7e34; }
        .current-image { max-width: 150px; height: auto; display: block; margin: 10px 0; border: 1px solid #ccc; padding: 5px; }
    </style>
</head>
<body>

<div class="header">
    <h1>✏️ Edit Spare Part</h1>
    <a href="manage_products.php">← Back to Product List</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="container">
    <h2>Editing: **<?php echo htmlspecialchars($name); ?>** (ID: <?php echo $product_id; ?>)</h2>
    
    <?php if (!empty($message)): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <form class="edit-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
        
        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
        <input type="hidden" name="old_image_path" value="<?php echo htmlspecialchars($image_path); ?>">

        <label>Product Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
        
        <label>Category</label>
        <select name="category" required>
            <option value="Car" <?php if($category == 'Car') echo 'selected'; ?>>Car</option>
            <option value="Motorbike" <?php if($category == 'Motorbike') echo 'selected'; ?>>Motorbike</option>
        </select>
        
        <label>Description</label>
        <textarea name="description" rows="3" required><?php echo htmlspecialchars($description); ?></textarea>
        
        <div style="display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label>Price (Ksh)</label>
                <input type="number" name="price" step="0.01" min="0.01" value="<?php echo htmlspecialchars($price); ?>" required>
            </div>
            <div style="flex: 1;">
                <label>Stock Quantity</label>
                <input type="number" name="stock" min="0" value="<?php echo htmlspecialchars($stock); ?>" required>
            </div>
        </div>

        <label>Current Image</label>
        <?php if (!empty($image_path)): ?>
            <img src="<?php echo "../" . htmlspecialchars($image_path); ?>" alt="Current Product Image" class="current-image">
        <?php else: ?>
            <p>No image uploaded.</p>
        <?php endif; ?>
        
        <label for="product_image">Replace Image (Optional: JPG/PNG max 5MB)</label>
        <input type="file" name="product_image" id="product_image" accept="image/jpeg, image/png">
        
        <button type="submit" name="update_product">Update Product Details</button>
        <a href="manage_products.php" style="background-color: #6c757d; color: white; padding: 10px 15px; border-radius: 4px; text-decoration: none; display: inline-block; margin-left: 10px;">Cancel</a>
    </form>

</div>
</body>
</html>