<?php
// Start session
session_start();

// Check if user is already logged in
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    // Redirect based on user type
    if ($_SESSION["user_type"] == "admin") {
        header("location: admin/dashboard.php");
    } else {
        header("location: customer/catalog.php");
    }
    exit;
}

// Include database connection
require_once "config.php";

$email = $password = "";
$login_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["login_submit"])){

    // Check if email is empty
    if(empty(trim($_POST["email"]))){
        $login_err = "Please enter email.";
    } else{
        $email = trim($_POST["email"]);
    }
    
    // Check if password is empty
    if(empty(trim($_POST["password"]))){
        $login_err = "Please enter your password.";
    } else{
        $password = trim($_POST["password"]);
    }

    // Validate credentials
    if(empty($login_err)){
        // Prepare a select statement
        $sql = "SELECT user_id, full_name, user_type, password_hash FROM users WHERE email = ?";
        
        if($stmt = $conn->prepare($sql)){
            $stmt->bind_param("s", $param_email);
            
            // Set parameters
            $param_email = $email;
            
            // Attempt to execute the prepared statement
            if($stmt->execute()){
                // Store result
                $stmt->store_result();
                
                // Check if email exists, if yes then verify password
                if($stmt->num_rows == 1){                    
                    // Bind result variables
                    $stmt->bind_result($user_id, $full_name, $user_type, $hashed_password);
                    if($stmt->fetch()){
                        if(password_verify($password, $hashed_password)){
                            // Password is correct, so start a new session
                            session_start();
                            
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["user_id"] = $user_id;
                            $_SESSION["full_name"] = $full_name;
                            $_SESSION["email"] = $email;
                            $_SESSION["user_type"] = $user_type;                            
                            
                            // Redirect user to appropriate dashboard
                            if ($user_type == "admin") {
                                header("location: admin/dashboard.php");
                            } else {
                                header("location: customer/catalog.php");
                            }
                        } else{
                            // Password is not valid
                            $login_err = "Invalid email or password.";
                        }
                    }
                } else{
                    // Email doesn't exist
                    $login_err = "Invalid email or password.";
                }
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close statement
            $stmt->close();
        }
    }
    
    // Close connection
    $conn->close();
    
    // If error, display it and redirect back to index
    if (!empty($login_err)) {
        // You might want to pass the error back to index.php using URL parameters or another session variable
        echo $login_err;
        echo "<br><a href='index.php'>Go Back</a>";
        // header("location: index.php?error=" . urlencode($login_err));
        exit;
    }
} else {
    // If accessed directly, redirect to homepage
    header("location: index.php");
    exit();
}
?>