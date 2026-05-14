<?php
// Include the database connection file
require_once "config.php";

// Include PHP Mailer (You need to install/download PHPMailer for this to work!)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Note: Install PHPMailer via Composer: composer require phpmailer/phpmailer

function sendNotificationEmail($recipientEmail, $recipientName) {
    // This function requires a working PHPMailer setup and SMTP configuration
    // For simplicity, I'm providing the structure. You must fill in your SMTP details.
    
    // Create an instance; passing `true` enables exceptions
    // $mail = new PHPMailer(true); 

    try {
        //Server settings (You MUST replace these with your actual GMAIL SMTP details)
        // $mail->isSMTP(); 
        // $mail->Host       = 'smtp.gmail.com'; // or your mail server
        // $mail->SMTPAuth   = true; 
        // $mail->Username   = 'your_gmail_address@gmail.com'; // SMTP username
        // $mail->Password   = 'your_gmail_app_password'; // SMTP password (use App Password for Gmail)
        // $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
        // $mail->Port       = 587; 

        //Recipients
        // $mail->setFrom('no-reply@yourdomain.com', 'Spare Parts System');
        // $mail->addAddress($recipientEmail, $recipientName); 

        //Content
        // $mail->isHTML(true); 
        // $mail->Subject = 'Registration Successful!';
        // $mail->Body    = "Dear $recipientName,<br><br>Your account on the Spare Parts E-commerce system has been successfully registered.<br><br>You can now log in and start using the system.<br><br>Thank you!";
        // $mail->AltBody = "Your account on the Spare Parts E-commerce system has been successfully registered. Thank you!";

        // $mail->send();
        // return true;

    } catch (Exception $e) {
        // Log error but don't show to user
        // error_log("Mailer Error: {$mail->ErrorInfo}");
        // return false;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | AutoPartsPro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2c3e50;
            --secondary: #e74c3c;
            --accent: #3498db;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --success: #27ae60;
            --warning: #f39c12;
            --gray: #95a5a6;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            display: flex;
            max-width: 1200px;
            width: 100%;
            min-height: 700px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
        }

        .illustration-side {
            flex: 1;
            background: linear-gradient(135deg, var(--primary), #1a2530);
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .illustration-side::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') center/cover;
            opacity: 0.2;
        }

        .logo {
            position: absolute;
            top: 30px;
            left: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            text-decoration: none;
            z-index: 1;
        }

        .logo i {
            color: var(--secondary);
            font-size: 2rem;
        }

        .illustration-content {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 0 20px;
        }

        .illustration-content h1 {
            font-size: 2.8rem;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .illustration-content p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 40px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .features {
            display: grid;
            grid-template-columns: 1fr;
            gap: 25px;
            max-width: 400px;
            margin: 0 auto;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }

        .feature-item i {
            font-size: 1.5rem;
            color: var(--accent);
        }

        .form-side {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .form-header h2 {
            font-size: 2.2rem;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .form-header p {
            color: var(--gray);
            font-size: 1.1rem;
        }

        .form-wrapper {
            max-width: 450px;
            margin: 0 auto;
            width: 100%;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            font-size: 1rem;
            transition: var(--transition);
            background: #f8f9fa;
        }

        .form-control:focus {
            border-color: var(--accent);
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            background: white;
        }

        .select-wrapper {
            position: relative;
        }

        .select-wrapper::after {
            content: '▼';
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            pointer-events: none;
        }

        .user-type-select {
            appearance: none;
            cursor: pointer;
        }

        .password-field {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            font-size: 1.2rem;
        }

        .role-info {
            background: var(--light);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid var(--accent);
            display: none;
        }

        .role-info.show {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        .role-info h4 {
            color: var(--primary);
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .role-info h4 i {
            color: var(--accent);
        }

        .role-info ul {
            list-style: none;
            padding-left: 10px;
        }

        .role-info li {
            margin-bottom: 5px;
            font-size: 0.9rem;
            color: var(--dark);
            position: relative;
            padding-left: 20px;
        }

        .role-info li:before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--success);
            font-weight: bold;
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            padding: 18px;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 20px;
            position: relative;
            overflow: hidden;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(52, 152, 219, 0.2);
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .btn-submit .spinner {
            display: none;
            margin-right: 10px;
        }

        .btn-submit.loading .spinner {
            display: inline-block;
            animation: spin 1s linear infinite;
        }

        .form-footer {
            text-align: center;
            margin-top: 30px;
            color: var(--gray);
        }

        .form-footer a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        .message-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            max-width: 400px;
        }

        .alert {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideIn 0.3s ease;
            box-shadow: var(--shadow);
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 5px solid var(--success);
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 5px solid var(--secondary);
        }

        .alert i {
            font-size: 1.5rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .steps-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }

        .steps-indicator::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e1e5e9;
            z-index: 1;
        }

        .step {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }

        .step-circle {
            width: 30px;
            height: 30px;
            background: #e1e5e9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: 600;
            color: #666;
            transition: var(--transition);
        }

        .step.active .step-circle {
            background: var(--accent);
            color: white;
        }

        .step.completed .step-circle {
            background: var(--success);
            color: white;
        }

        .step-text {
            font-size: 0.85rem;
            color: var(--gray);
        }

        .step.active .step-text {
            color: var(--accent);
            font-weight: 500;
        }

        .form-step {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .form-step.active {
            display: block;
        }

        .form-navigation {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn-nav {
            flex: 1;
            padding: 15px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: 2px solid var(--accent);
            background: white;
            color: var(--accent);
        }

        .btn-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-nav.next {
            background: var(--accent);
            color: white;
        }

        .btn-nav:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }

        @media (max-width: 992px) {
            .register-container {
                flex-direction: column;
                max-width: 600px;
            }
            
            .illustration-side {
                padding: 40px 20px;
            }
            
            .illustration-content h1 {
                font-size: 2.2rem;
            }
            
            .form-side {
                padding: 40px 30px;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 10px;
            }
            
            .register-container {
                border-radius: 15px;
            }
            
            .form-side {
                padding: 30px 20px;
            }
            
            .form-header h2 {
                font-size: 1.8rem;
            }
            
            .steps-indicator {
                margin-bottom: 20px;
            }
            
            .step-text {
                font-size: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["register_submit"])) {
        $full_name = trim($_POST["full_name"]);
        $email = trim($_POST["email"]);
        $user_type = $_POST["user_type"];
        $phone_number = trim($_POST["phone_number"]);
        $id_no = ($user_type === 'admin') ? trim($_POST["id_no"]) : null;
        $password = ($user_type === 'customer') ? $_POST["password"] : $phone_number;
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $errors = [];
        
        // Validation
        if (empty($full_name)) $errors[] = "Full name is required";
        if (empty($email)) $errors[] = "Email is required";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
        if (empty($user_type)) $errors[] = "Please select user type";
        if ($user_type === 'customer' && empty($_POST["password"])) $errors[] = "Password is required for customers";
        if ($user_type === 'admin' && empty($id_no)) $errors[] = "Admin ID number is required";
        
        if (empty($errors)) {
            // Check if email already exists
            // FIXED: Changed 'id' to 'user_id' or use the correct column name from your users table
            // If you don't know the primary key column name, you can use:
            $check_sql = "SELECT email FROM users WHERE email = ?";
            if ($check_stmt = $conn->prepare($check_sql)) {
                $check_stmt->bind_param("s", $email);
                $check_stmt->execute();
                $check_stmt->store_result();
                
                if ($check_stmt->num_rows > 0) {
                    $errors[] = "This email is already registered";
                }
                $check_stmt->close();
            } else {
                $errors[] = "Database error. Please try again later.";
            }
        }
        
        if (empty($errors)) {
            $sql = "INSERT INTO users (full_name, email, phone_number, password_hash, user_type, id_no) VALUES (?, ?, ?, ?, ?, ?)";
            
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("ssssss", $full_name, $email, $phone_number, $password_hash, $user_type, $id_no);
                
                if ($stmt->execute()) {
                    echo '<div class="message-container">';
                    echo '<div class="alert alert-success">';
                    echo '<i class="fas fa-check-circle"></i>';
                    echo '<div>';
                    echo '<strong>Success!</strong> Registration complete! Redirecting to login...';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    
                    // Send email notification
                    // sendNotificationEmail($email, $full_name);
                    
                    // Redirect after 2 seconds
                    echo '<script>
                        setTimeout(function() {
                            window.location.href = "index.php";
                        }, 2000);
                    </script>';
                } else {
                    echo '<div class="message-container">';
                    echo '<div class="alert alert-error">';
                    echo '<i class="fas fa-exclamation-circle"></i>';
                    echo '<div>';
                    echo '<strong>Error!</strong> Registration failed. Please try again.';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                $stmt->close();
            } else {
                echo '<div class="message-container">';
                echo '<div class="alert alert-error">';
                echo '<i class="fas fa-exclamation-circle"></i>';
                echo '<div>';
                echo '<strong>Error!</strong> Database error. Please try again.';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '<div class="message-container">';
            echo '<div class="alert alert-error">';
            echo '<i class="fas fa-exclamation-circle"></i>';
            echo '<div>';
            echo '<strong>Error!</strong> ' . implode('<br>', $errors);
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
        
        if (isset($conn) && $conn) {
            $conn->close();
        }
    }
    ?>
    
    <div class="register-container">
        <!-- Left Side: Illustration and Features -->
        <div class="illustration-side">
            <a href="index.php" class="logo">
                <i class="fas fa-car"></i>
                AutoPartsPro
            </a>
            
            <div class="illustration-content">
                <h1>Join AutoPartsPro</h1>
                <p>Create your account and get access to thousands of genuine spare parts with exclusive benefits for registered members.</p>
                
                <div class="features">
                    <div class="feature-item">
                        <i class="fas fa-shield-alt"></i>
                        <div>
                            <h4>Secure Account</h4>
                            <p>Your data is protected with encryption</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <i class="fas fa-shipping-fast"></i>
                        <div>
                            <h4>Fast Delivery</h4>
                            <p>Priority shipping for registered users</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <i class="fas fa-tags"></i>
                        <div>
                            <h4>Exclusive Discounts</h4>
                            <p>Special offers for members only</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <i class="fas fa-headset"></i>
                        <div>
                            <h4>24/7 Support</h4>
                            <p>Dedicated customer service</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side: Registration Form -->
        <div class="form-side">
            <div class="form-header">
                <h2>Create Account</h2>
                <p>Fill in your details to get started</p>
            </div>
            
            <div class="steps-indicator">
                <div class="step active" data-step="1">
                    <div class="step-circle">1</div>
                    <div class="step-text">Account Type</div>
                </div>
                <div class="step" data-step="2">
                    <div class="step-circle">2</div>
                    <div class="step-text">Personal Info</div>
                </div>
                <div class="step" data-step="3">
                    <div class="step-circle">3</div>
                    <div class="step-text">Credentials</div>
                </div>
            </div>
            
            <form id="registerForm" action="" method="POST" class="form-wrapper">
                <!-- Step 1: Account Type -->
                <div class="form-step active" data-step="1">
                    <div class="form-group">
                        <label for="user_type_select">I want to register as:</label>
                        <div class="select-wrapper">
                            <select name="user_type" id="user_type_select" class="form-control user-type-select" required>
                                <option value="">-- Select Account Type --</option>
                                <option value="customer">Customer</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="role-info" id="customerInfo">
                        <h4><i class="fas fa-user"></i> Customer Account</h4>
                        <p>Perfect for individuals purchasing spare parts:</p>
                        <ul>
                            <li>Browse and purchase spare parts</li>
                            <li>Track your orders</li>
                            <li>Save favorite items</li>
                            <li>Get exclusive discounts</li>
                            <li>24/7 customer support</li>
                        </ul>
                    </div>
                    
                    <div class="role-info" id="adminInfo">
                        <h4><i class="fas fa-user-shield"></i> Administrator Account</h4>
                        <p>For system administrators and staff:</p>
                        <ul>
                            <li>Manage product inventory</li>
                            <li>Process customer orders</li>
                            <li>Generate sales reports</li>
                            <li>Manage user accounts</li>
                            <li>System configuration</li>
                        </ul>
                    </div>
                    
                    <div class="form-navigation">
                        <button type="button" class="btn-nav next" onclick="nextStep()" id="nextBtn1" disabled>
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Step 2: Personal Information -->
                <div class="form-step" data-step="2">
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Enter your full name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email address" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone_number">Phone Number *</label>
                        <input type="tel" id="phone_number" name="phone_number" class="form-control" placeholder="Enter your phone number" required>
                    </div>
                    
                    <div class="form-navigation">
                        <button type="button" class="btn-nav" onclick="prevStep()">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>
                        <button type="button" class="btn-nav next" onclick="nextStep()" id="nextBtn2" disabled>
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Step 3: Credentials -->
                <div class="form-step" data-step="3">
                    <div id="customerFields">
                        <div class="form-group">
                            <label for="password">Create Password *</label>
                            <div class="password-field">
                                <input type="password" id="password" name="password" class="form-control" placeholder="Create a strong password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small style="color: var(--gray); font-size: 0.85rem; margin-top: 5px; display: block;">
                                <i class="fas fa-info-circle"></i> Password must be at least 8 characters
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirm Password *</label>
                            <div class="password-field">
                                <input type="password" id="confirm_password" class="form-control" placeholder="Confirm your password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div id="adminFields" style="display: none;">
                        <div class="form-group">
                            <label for="id_no">Admin ID Number *</label>
                            <input type="text" id="id_no" name="id_no" class="form-control" placeholder="Enter your admin ID number">
                        </div>
                        
                        <div class="alert" style="background: #d1ecf1; color: #0c5460; border-left: 5px solid #17a2b8;">
                            <i class="fas fa-info-circle"></i>
                            <div>
                                <strong>Note:</strong> Your phone number will be used as your initial password. 
                                You can change it after logging in.
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div style="background: #f8f9fa; padding: 15px; border-radius: 10px; font-size: 0.9rem;">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <input type="checkbox" id="terms" name="terms" required style="width: auto;">
                                <span>I agree to the <a href="#" style="color: var(--accent);">Terms of Service</a> and <a href="#" style="color: var(--accent);">Privacy Policy</a></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-navigation">
                        <button type="button" class="btn-nav" onclick="prevStep()">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>
                        <button type="submit" name="register_submit" class="btn-submit" id="submitBtn" disabled>
                            <i class="fas fa-user-plus"></i> Create Account
                        </button>
                    </div>
                </div>
            </form>
            
            <div class="form-footer">
                <p>Already have an account? <a href="index.php">Login here</a></p>
                <p style="margin-top: 10px; font-size: 0.9rem;">
                    <i class="fas fa-lock"></i> Your information is secure with us
                </p>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;
        const totalSteps = 3;
        
        function showStep(step) {
            // Hide all steps
            document.querySelectorAll('.form-step').forEach(el => {
                el.classList.remove('active');
            });
            
            // Show current step
            document.querySelector(`.form-step[data-step="${step}"]`).classList.add('active');
            
            // Update steps indicator
            document.querySelectorAll('.step').forEach(el => {
                const stepNum = parseInt(el.dataset.step);
                el.classList.remove('active', 'completed');
                if (stepNum === step) {
                    el.classList.add('active');
                } else if (stepNum < step) {
                    el.classList.add('completed');
                }
            });
            
            currentStep = step;
        }
        
        function nextStep() {
            if (validateStep(currentStep)) {
                if (currentStep < totalSteps) {
                    showStep(currentStep + 1);
                }
            }
        }
        
        function prevStep() {
            if (currentStep > 1) {
                showStep(currentStep - 1);
            }
        }
        
        function validateStep(step) {
            let isValid = true;
            
            if (step === 1) {
                const userType = document.getElementById('user_type_select').value;
                isValid = userType !== '';
                
                if (isValid) {
                    // Show appropriate role info
                    document.getElementById('customerInfo').classList.toggle('show', userType === 'customer');
                    document.getElementById('adminInfo').classList.toggle('show', userType === 'admin');
                    
                    // Show/hide fields for step 3
                    document.getElementById('customerFields').style.display = userType === 'customer' ? 'block' : 'none';
                    document.getElementById('adminFields').style.display = userType === 'admin' ? 'block' : 'none';
                    
                    // Update required attribute for password field
                    const passwordField = document.getElementById('password');
                    passwordField.required = userType === 'customer';
                    
                    // Update required attribute for id_no field
                    const idNoField = document.getElementById('id_no');
                    if (idNoField) {
                        idNoField.required = userType === 'admin';
                    }
                }
            } else if (step === 2) {
                const fields = ['full_name', 'email', 'phone_number'];
                fields.forEach(fieldId => {
                    const field = document.getElementById(fieldId);
                    if (!field.value.trim()) {
                        isValid = false;
                        field.style.borderColor = 'var(--secondary)';
                    } else {
                        field.style.borderColor = '#e1e5e9';
                    }
                });
                
                // Email validation
                const emailField = document.getElementById('email');
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (emailField.value && !emailRegex.test(emailField.value)) {
                    isValid = false;
                    emailField.style.borderColor = 'var(--secondary)';
                }
            } else if (step === 3) {
                const userType = document.getElementById('user_type_select').value;
                
                if (userType === 'customer') {
                    const password = document.getElementById('password').value;
                    const confirmPassword = document.getElementById('confirm_password').value;
                    
                    if (password.length < 8) {
                        isValid = false;
                        alert('Password must be at least 8 characters long');
                        document.getElementById('password').style.borderColor = 'var(--secondary)';
                    } else if (password !== confirmPassword) {
                        isValid = false;
                        alert('Passwords do not match');
                        document.getElementById('password').style.borderColor = 'var(--secondary)';
                        document.getElementById('confirm_password').style.borderColor = 'var(--secondary)';
                    } else {
                        document.getElementById('password').style.borderColor = '#e1e5e9';
                        document.getElementById('confirm_password').style.borderColor = '#e1e5e9';
                    }
                } else if (userType === 'admin') {
                    const idNo = document.getElementById('id_no').value;
                    if (!idNo.trim()) {
                        isValid = false;
                        alert('Admin ID number is required');
                        document.getElementById('id_no').style.borderColor = 'var(--secondary)';
                    } else {
                        document.getElementById('id_no').style.borderColor = '#e1e5e9';
                    }
                }
            }
            
            return isValid;
        }
        
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const toggleBtn = field.nextElementSibling;
            const icon = toggleBtn.querySelector('i');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        
        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // User type change
            document.getElementById('user_type_select').addEventListener('change', function() {
                const isSelected = this.value !== '';
                document.getElementById('nextBtn1').disabled = !isSelected;
                
                // Show appropriate role info
                document.getElementById('customerInfo').classList.toggle('show', this.value === 'customer');
                document.getElementById('adminInfo').classList.toggle('show', this.value === 'admin');
            });
            
            // Form validation on input for step 2
            const step2Fields = ['full_name', 'email', 'phone_number'];
            step2Fields.forEach(fieldId => {
                document.getElementById(fieldId).addEventListener('input', function() {
                    const allFilled = step2Fields.every(id => {
                        return document.getElementById(id).value.trim() !== '';
                    });
                    
                    // Email validation
                    const emailField = document.getElementById('email');
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    const emailValid = emailField.value && emailRegex.test(emailField.value);
                    
                    document.getElementById('nextBtn2').disabled = !allFilled || !emailValid;
                });
            });
            
            // Terms checkbox
            document.getElementById('terms').addEventListener('change', function() {
                document.getElementById('submitBtn').disabled = !this.checked;
            });
        });
        
        // Handle form submission
        document.getElementById('registerForm').addEventListener('submit', function