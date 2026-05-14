<?php
// Start session for login/logout functionality
session_start();

// Check if user is logged in
$is_logged_in = isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;
$user_type = $is_logged_in ? $_SESSION["user_type"] : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoPartsPro | Car & Motorbike Spare Parts</title>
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
            --gray: #95a5a6;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9f9f9;
        }

        /* Navbar Styles */
        .navbar {
            background: linear-gradient(135deg, var(--primary), #1a2530);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            text-decoration: none;
        }

        .logo i {
            color: var(--secondary);
            font-size: 2rem;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: var(--transition);
        }

        .nav-links a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .nav-links a i {
            margin-right: 8px;
        }

        .user-info {
            color: white;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info .user-type {
            background: var(--secondary);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .logout-btn {
            background: var(--secondary);
            color: white;
            padding: 8px 20px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .logout-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            padding: 8rem 5%;
            margin-bottom: 4rem;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 2rem;
            opacity: 0.9;
        }

        .cta-button {
            display: inline-block;
            background: var(--secondary);
            color: white;
            padding: 15px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .cta-button:hover {
            background: #c0392b;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* Auth Forms */
        .auth-container {
            display: flex;
            justify-content: center;
            gap: 3rem;
            padding: 3rem 5%;
            flex-wrap: wrap;
        }

        .auth-form {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 450px;
            transition: var(--transition);
        }

        .auth-form:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .auth-form h3 {
            color: var(--primary);
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }

        .auth-form h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--secondary);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--accent);
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .password-toggle {
            display: flex;
            align-items: center;
            margin-top: 8px;
            font-size: 0.9rem;
            cursor: pointer;
            color: var(--gray);
        }

        .password-toggle input {
            margin-right: 8px;
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            padding: 15px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 14px rgba(52, 152, 219, 0.2);
        }

        .form-switch {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--gray);
        }

        .form-switch a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
        }

        /* About Section */
        .about-section {
            padding: 5rem 5%;
            background: white;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--secondary);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .feature-card {
            background: var(--light);
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            transition: var(--transition);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow);
        }

        .feature-card i {
            font-size: 3rem;
            color: var(--accent);
            margin-bottom: 1rem;
        }

        .feature-card h4 {
            color: var(--primary);
            margin-bottom: 1rem;
        }

        /* Contact Section */
        .contact-section {
            padding: 5rem 5%;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .contact-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .contact-info {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .contact-info h3 {
            color: var(--primary);
            margin-bottom: 2rem;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .contact-item i {
            color: var(--accent);
            font-size: 1.2rem;
            margin-right: 1rem;
            margin-top: 5px;
        }

        .contact-form .form-group {
            margin-bottom: 1.5rem;
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        /* Footer */
        .footer {
            background: var(--primary);
            color: white;
            padding: 3rem 5% 1rem;
            margin-top: 4rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 2rem;
        }

        .footer-logo {
            font-size: 2rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1rem;
        }

        .footer-links h4 {
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: #ddd;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--secondary);
            padding-left: 5px;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--secondary);
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #ddd;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .auth-container {
                flex-direction: column;
                align-items: center;
            }
            
            .auth-form {
                width: 100%;
            }
        }

        /* Welcome Message */
        .welcome-section {
            text-align: center;
            padding: 4rem 5%;
            background: white;
            margin: 2rem auto;
            max-width: 1200px;
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .welcome-section h2 {
            color: var(--primary);
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .user-welcome {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            padding: 3rem;
            border-radius: 15px;
            margin-bottom: 2rem;
        }

        .user-type-badge {
            display: inline-block;
            background: var(--secondary);
            color: white;
            padding: 8px 25px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-top: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .dashboard-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .dashboard-link {
            background: white;
            color: var(--primary);
            padding: 15px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            border: 2px solid var(--accent);
        }

        .dashboard-link:hover {
            background: var(--accent);
            color: white;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <a href="index.php" class="logo">
            <i class="fas fa-car"></i>
            AutoPartsPro
        </a>
        
        <div class="nav-links">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <a href="#about"><i class="fas fa-info-circle"></i> About</a>
            <a href="#contact"><i class="fas fa-envelope"></i> Contact</a>
            <a href="#"><i class="fas fa-bell"></i> Notifications</a>
            
            <?php if ($is_logged_in): ?>
                <div class="user-info">
                    <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION["full_name"]); ?></span>
                    <span class="user-type"><?php echo strtoupper($user_type); ?></span>
                    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Find Genuine Spare Parts for Your Vehicle</h1>
        <p>AutoPartsPro offers a wide range of authentic car and motorbike spare parts with guaranteed quality and competitive prices. Fast delivery across the country.</p>
        
        <?php if (!$is_logged_in): ?>
            <a href="#auth" class="cta-button">Get Started Now</a>
        <?php else: ?>
            <a href="<?php echo $user_type === 'admin' ? 'admin/dashboard.php' : 'customer/catalog.php'; ?>" class="cta-button">
                <?php echo $user_type === 'admin' ? 'Go to Dashboard' : 'Start Shopping'; ?>
            </a>
        <?php endif; ?>
    </section>

    <?php if ($is_logged_in): ?>
        <!-- Welcome Message for Logged-in Users -->
        <section class="welcome-section">
            <div class="user-welcome">
                <h2>Welcome back, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!</h2>
                <p>We're glad to see you again. Your journey with AutoPartsPro continues...</p>
                <div class="user-type-badge"><?php echo strtoupper($user_type); ?> ACCOUNT</div>
            </div>
            
            <div class="dashboard-links">
                <?php if ($user_type === 'admin'): ?>
                    <a href="admin/dashboard.php" class="dashboard-link"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</a>
                    <a href="admin/inventory.php" class="dashboard-link"><i class="fas fa-boxes"></i> Manage Inventory</a>
                    <a href="admin/orders.php" class="dashboard-link"><i class="fas fa-clipboard-list"></i> View Orders</a>
                    <a href="admin/users.php" class="dashboard-link"><i class="fas fa-users"></i> Manage Users</a>
                <?php else: ?>
                    <a href="customer/catalog.php" class="dashboard-link"><i class="fas fa-shopping-cart"></i> Browse Catalog</a>
                    <a href="customer/orders.php" class="dashboard-link"><i class="fas fa-history"></i> My Orders</a>
                    <a href="customer/cart.php" class="dashboard-link"><i class="fas fa-shopping-bag"></i> View Cart</a>
                    <a href="customer/profile.php" class="dashboard-link"><i class="fas fa-user-cog"></i> My Profile</a>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!$is_logged_in): ?>
        <!-- Authentication Forms -->
        <section id="auth" class="auth-container">
            <!-- Login Form -->
            <div class="auth-form">
                <h3><i class="fas fa-sign-in-alt"></i> Login to Your Account</h3>
                <form action="login.php" method="post">
                    <div class="form-group">
                        <label for="login_email">Email Address</label>
                        <input type="email" id="login_email" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="login_password">Password</label>
                        <input type="password" id="login_password" name="password" class="form-control" placeholder="Enter your password" required>
                        <div class="password-toggle">
                            <input type="checkbox" onclick="togglePassword('login_password')">
                            <span>Show Password</span>
                        </div>
                    </div>
                    
                    <button type="submit" name="login_submit" class="btn-submit">Login</button>
                    
                    <div class="form-switch">
                        Don't have an account? <a href="#" onclick="showRegister()">Register here</a>
                    </div>
                </form>
            </div>

            <!-- Register Form -->
            <div class="auth-form" id="register_form" style="display: none;">
                <h3><i class="fas fa-user-plus"></i> Create New Account</h3>
                <form action="register.php" method="post">
                    <div class="form-group">
                        <label for="user_type_select">Register as:</label>
                        <select name="user_type" id="user_type_select" class="form-control" required onchange="toggleRegisterFields(this.value)">
                            <option value="">-- Select Account Type --</option>
                            <option value="customer">Customer</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="reg_full_name">Full Name</label>
                        <input type="text" id="reg_full_name" name="full_name" class="form-control" placeholder="Enter your full name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="reg_email">Email Address</label>
                        <input type="email" id="reg_email" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>
                    
                    <div id="customer_fields" style="display: none;">
                        <div class="form-group">
                            <label for="reg_phone">Phone Number</label>
                            <input type="text" id="reg_phone" name="phone_number" class="form-control" placeholder="Enter phone number">
                        </div>
                        
                        <div class="form-group">
                            <label for="reg_password">Password</label>
                            <input type="password" id="reg_password" name="password" class="form-control" placeholder="Create a password">
                            <div class="password-toggle">
                                <input type="checkbox" onclick="togglePassword('reg_password')">
                                <span>Show Password</span>
                            </div>
                        </div>
                    </div>
                    
                    <div id="admin_fields" style="display: none;">
                        <div class="form-group">
                            <label for="reg_id_no">Admin ID Number</label>
                            <input type="text" id="reg_id_no" name="id_no" class="form-control" placeholder="Enter admin ID number">
                        </div>
                        <div class="form-group">
                            <label for="reg_admin_phone">Phone Number (Will be used as password)</label>
                            <input type="text" id="reg_admin_phone" name="phone_number" class="form-control" placeholder="Enter phone number">
                        </div>
                        <p style="color: var(--secondary); font-size: 0.9rem; margin-top: -10px;">
                            <i class="fas fa-info-circle"></i> Phone number will be used as initial password
                        </p>
                    </div>
                    
                    <button type="submit" name="register_submit" class="btn-submit">Create Account</button>
                    
                    <div class="form-switch">
                        Already have an account? <a href="#" onclick="showLogin()">Login here</a>
                    </div>
                </form>
            </div>
        </section>
    <?php endif; ?>

    <!-- About Section -->
    <section id="about" class="about-section">
        <h2 class="section-title">Why Choose AutoPartsPro?</h2>
        <div class="features">
            <div class="feature-card">
                <i class="fas fa-shield-alt"></i>
                <h4>100% Genuine Parts</h4>
                <p>All parts are sourced directly from manufacturers with authenticity guarantees and warranty coverage.</p>
            </div>
            
            <div class="feature-card">
                <i class="fas fa-shipping-fast"></i>
                <h4>Fast Delivery</h4>
                <p>Same-day dispatch available for in-stock items. Nationwide delivery within 1-3 business days.</p>
            </div>
            
            <div class="feature-card">
                <i class="fas fa-headset"></i>
                <h4>Expert Support</h4>
                <p>Our team of automotive experts is available 24/7 to help you find the right parts for your vehicle.</p>
            </div>
            
            <div class="feature-card">
                <i class="fas fa-undo-alt"></i>
                <h4>Easy Returns</h4>
                <p>30-day return policy with no questions asked. We make returns and exchanges hassle-free.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <h2 class="section-title">Get In Touch</h2>
        <div class="contact-container">
            <div class="contact-info">
                <h3>Contact Information</h3>
                
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>Our Location</h4>
                        <p>123 Auto Street, Motor City<br>Nairobi, Kenya</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4>Phone Number</h4>
                        <p>+254 700 123 456<br>+254 711 987 654</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email Address</h4>
                        <p>info@autopartspro.com<br>support@autopartspro.com</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h4>Working Hours</h4>
                        <p>Monday - Friday: 8:00 AM - 8:00 PM<br>Saturday: 9:00 AM - 6:00 PM<br>Sunday: 10:00 AM - 4:00 PM</p>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <h3>Send Us a Message</h3>
                <form action="contact.php" method="post">
                    <div class="form-group">
                        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                    </div>
                    
                    <div class="form-group">
                        <textarea name="message" class="form-control" placeholder="Your Message" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-about">
                <a href="#" class="footer-logo">
                    <i class="fas fa-car"></i>
                    AutoPartsPro
                </a>
                <p>Your trusted partner for genuine vehicle spare parts since 2010. We deliver quality and reliability right to your doorstep.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#contact">Contact Us</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>
            
            <div class="footer-links">
                <h4>Our Services</h4>
                <ul>
                    <li><a href="#">Spare Parts Sales</a></li>
                    <li><a href="#">Vehicle Diagnostics</a></li>
                    <li><a href="#">Installation Services</a></li>
                    <li><a href="#">Technical Support</a></li>
                    <li><a href="#">Bulk Orders</a></li>
                </ul>
            </div>
            
            <div class="footer-links">
                <h4>Vehicle Brands</h4>
                <ul>
                    <li><a href="#">Toyota</a></li>
                    <li><a href="#">Honda</a></li>
                    <li><a href="#">Ford</a></li>
                    <li><a href="#">BMW</a></li>
                    <li><a href="#">Mercedes-Benz</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2024 AutoPartsPro. All rights reserved. | Designed with <i class="fas fa-heart" style="color: var(--secondary);"></i> for automotive enthusiasts</p>
            <p style="font-size: 0.9rem; margin-top: 10px;">Nairobi, Kenya | VAT No: KE000-123-456-789</p>
        </div>
    </footer>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            field.type = field.type === 'password' ? 'text' : 'password';
        }

        function showRegister() {
            document.getElementById('register_form').style.display = 'block';
            const loginForm = document.querySelector('.auth-form:first-child');
            if (loginForm) loginForm.style.display = 'none';
            
            // Scroll to auth section
            document.getElementById('auth').scrollIntoView({ behavior: 'smooth' });
        }
        
        function showLogin() {
            document.getElementById('register_form').style.display = 'none';
            const loginForm = document.querySelector('.auth-form:first-child');
            if (loginForm) loginForm.style.display = 'block';
            
            // Scroll to auth section
            document.getElementById('auth').scrollIntoView({ behavior: 'smooth' });
        }

        function toggleRegisterFields(userType) {
            const customerFields = document.getElementById('customer_fields');
            const adminFields = document.getElementById('admin_fields');
            
            if (userType === 'customer') {
                customerFields.style.display = 'block';
                adminFields.style.display = 'none';
                document.getElementById('reg_phone').required = true;
                document.getElementById('reg_password').required = true;
                document.getElementById('reg_id_no').required = false;
                document.getElementById('reg_admin_phone').required = false;
            } else if (userType === 'admin') {
                customerFields.style.display = 'none';
                adminFields.style.display = 'block';
                document.getElementById('reg_phone').required = false;
                document.getElementById('reg_password').required = false;
                document.getElementById('reg_id_no').required = true;
                document.getElementById('reg_admin_phone').required = true;
            } else {
                customerFields.style.display = 'none';
                adminFields.style.display = 'none';
                document.getElementById('reg_phone').required = false;
                document.getElementById('reg_password').required = false;
                document.getElementById('reg_id_no').required = false;
                document.getElementById('reg_admin_phone').required = false;
            }
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if(targetId !== '#') {
                    const targetElement = document.querySelector(targetId);
                    if(targetElement) {
                        targetElement.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const requiredFields = this.querySelectorAll('[required]');
                    let valid = true;
                    
                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            valid = false;
                            field.style.borderColor = 'var(--secondary)';
                        }
                    });
                    
                    if (!valid) {
                        e.preventDefault();
                        alert('Please fill in all required fields.');
                    }
                });
            });
        });
    </script>
</body>
</html>