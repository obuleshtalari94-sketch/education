<?php
require_once 'config/database.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Fetch user data
$sql = "SELECT id, name, email, phone, role, created_at FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    
    $update_sql = "UPDATE users SET name = ?, phone = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssi", $name, $phone, $user_id);
    
    if ($update_stmt->execute()) {
        $_SESSION['user_name'] = $name;
        $success_message = "Profile updated successfully!";
        // Refresh user data
        $user['name'] = $name;
        $user['phone'] = $phone;
    } else {
        $error_message = "Failed to update profile. Please try again.";
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Verify current password
    $pass_sql = "SELECT password FROM users WHERE id = ?";
    $pass_stmt = $conn->prepare($pass_sql);
    $pass_stmt->bind_param("i", $user_id);
    $pass_stmt->execute();
    $pass_result = $pass_stmt->get_result();
    $user_data = $pass_result->fetch_assoc();
    
    if (password_verify($current_password, $user_data['password'])) {
        if ($new_password === $confirm_password) {
            if (strlen($new_password) >= 6) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_pass_sql = "UPDATE users SET password = ? WHERE id = ?";
                $update_pass_stmt = $conn->prepare($update_pass_sql);
                $update_pass_stmt->bind_param("si", $hashed_password, $user_id);
                
                if ($update_pass_stmt->execute()) {
                    $success_message = "Password changed successfully!";
                } else {
                    $error_message = "Failed to change password. Please try again.";
                }
            } else {
                $error_message = "New password must be at least 6 characters long.";
            }
        } else {
            $error_message = "New password and confirm password do not match.";
        }
    } else {
        $error_message = "Current password is incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Education Equality Initiative</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Navbar Styles */
        .navbar {
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar-brand a {
            display: flex;
            align-items: center;
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: bold;
            color: #4a90e2;
        }
        
        .navbar-brand i {
            margin-right: 10px;
            font-size: 1.8rem;
        }
        
        .navbar-brand span {
            color: #2c3e50;
        }
        
        .navbar-menu {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            align-items: center;
        }
        
        .navbar-menu li a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .navbar-menu li a:hover {
            color: #4a90e2;
        }
        
        .donate-btn {
            background-color: #4a90e2;
            color: #ffffff !important;
            padding: 0.5rem 1.2rem !important;
            border-radius: 50px;
        }
        
        .login-btn {
            border: 1px solid #4a90e2;
            color: #4a90e2 !important;
            padding: 0.5rem 1.2rem !important;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .login-btn:hover {
            background-color: #4a90e2;
            color: #ffffff !important;
        }
        
        .register-btn {
            background-color: #f39c12;
            color: #ffffff !important;
            padding: 0.5rem 1.2rem !important;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .register-btn:hover {
            background-color: #e67e22;
        }
        
        /* Profile Section */
        .profile-section {
            flex: 1;
            padding: 60px 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }
        
        .profile-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .profile-header h1 {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .profile-header p {
            color: #7f8c8d;
            font-size: 1.1rem;
        }
        
        .profile-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .profile-card {
            background: #ffffff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .profile-card h2 {
            color: #2c3e50;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #4a90e2;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .profile-card h2 i {
            color: #4a90e2;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #4a90e2;
        }
        
        .form-group input[readonly] {
            background-color: #f5f5f5;
            cursor: not-allowed;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        
        .btn-primary {
            background-color: #4a90e2;
            color: #ffffff;
        }
        
        .btn-primary:hover {
            background-color: #357abd;
        }
        
        .btn-danger {
            background-color: #e74c3c;
            color: #ffffff;
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        .btn-block {
            display: block;
            width: 100%;
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .info-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        
        .info-label {
            font-weight: 600;
            width: 120px;
            color: #2c3e50;
        }
        
        .info-value {
            flex: 1;
            color: #555;
        }
        
        .member-since {
            margin-top: 20px;
            padding: 15px;
            background: #ecf0f1;
            border-radius: 5px;
            text-align: center;
            color: #7f8c8d;
        }
        
        /* Footer */
        .footer {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 40px 0 20px;
            margin-top: auto;
        }
        
        .footer .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .footer-section h4 {
            margin-bottom: 15px;
        }
        
        .footer-section ul {
            list-style: none;
        }
        
        .footer-section ul li {
            margin-bottom: 8px;
        }
        
        .footer-section ul li a {
            color: #bdc3c7;
            text-decoration: none;
        }
        
        .social-icons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .social-icons a {
            color: #ffffff;
            background: rgba(255,255,255,0.1);
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            text-decoration: none;
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .navbar-menu {
                display: none;
            }
            
            .profile-grid {
                grid-template-columns: 1fr;
            }
            
            .profile-card {
                padding: 20px;
            }
            
            .info-row {
                flex-direction: column;
            }
            
            .info-label {
                width: 100%;
                margin-bottom: 5px;
            }
        }
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <a href="index.php">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Education Equality</span>
                </a>
            </div>
            <ul class="navbar-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="programs.php">Programs</a></li>
                <li><a href="scholarships.php">Scholarships</a></li>
                <li><a href="digital-learning.php">Digital Learning</a></li>
                <li><a href="success-stories.php">Success Stories</a></li>
                <li><a href="volunteer.php">Volunteer</a></li>
                <li><a href="donate.php" class="donate-btn">Donate</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if(isLoggedIn()): ?>
                    <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="login-btn">Login</a></li>
                    <li><a href="register.php" class="register-btn">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    
    <!-- Profile Section -->
    <section class="profile-section">
        <div class="container">
            <div class="profile-header">
                <h1>My Profile</h1>
                <p>Manage your account settings and preferences</p>
            </div>
            
            <?php if($success_message): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>
            
            <?php if($error_message): ?>
                <div class="alert alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <div class="profile-grid">
                <!-- Profile Information -->
                <div class="profile-card">
                    <h2><i class="fas fa-user-circle"></i> Profile Information</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                            <small style="color: #7f8c8d;">Email cannot be changed</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
                        </div>
                        
                        <button type="submit" name="update_profile" class="btn btn-primary btn-block">Update Profile</button>
                    </form>
                </div>
                
                <!-- Change Password -->
                <div class="profile-card">
                    <h2><i class="fas fa-lock"></i> Change Password</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password" required>
                            <small style="color: #7f8c8d;">Minimum 6 characters</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" required>
                        </div>
                        
                        <button type="submit" name="change_password" class="btn btn-primary btn-block">Change Password</button>
                    </form>
                </div>
                
                <!-- Account Information -->
                <div class="profile-card">
                    <h2><i class="fas fa-info-circle"></i> Account Information</h2>
                    <div class="info-row">
                        <div class="info-label">Account Type:</div>
                        <div class="info-value">
                            <?php 
                            if($user['role'] == 'admin') {
                                echo '<span style="color: #e74c3c;"><i class="fas fa-shield-alt"></i> Administrator</span>';
                            } elseif($user['role'] == 'volunteer') {
                                echo '<span style="color: #f39c12;"><i class="fas fa-hands-helping"></i> Volunteer</span>';
                            } else {
                                echo '<span style="color: #4a90e2;"><i class="fas fa-user"></i> Regular User</span>';
                            }
                            ?>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Account Status:</div>
                        <div class="info-value"><span style="color: #27ae60;"><i class="fas fa-check-circle"></i> Active</span></div>
                    </div>
                    <div class="member-since">
                        <i class="fas fa-calendar-alt"></i> Member since <?php echo date('F d, Y', strtotime($user['created_at'])); ?>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="profile-card">
                    <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <a href="dashboard.php" class="btn btn-primary" style="text-align: center;">
                            <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                        </a>
                        <a href="scholarships.php" class="btn btn-primary" style="text-align: center; background-color: #f39c12;">
                            <i class="fas fa-graduation-cap"></i> Apply for Scholarships
                        </a>
                        <a href="volunteer.php" class="btn btn-primary" style="text-align: center; background-color: #27ae60;">
                            <i class="fas fa-hands-helping"></i> Become a Volunteer
                        </a>
                        <a href="donate.php" class="btn btn-primary" style="text-align: center; background-color: #e74c3c;">
                            <i class="fas fa-heart"></i> Make a Donation
                        </a>
                        <a href="logout.php" class="btn btn-danger" style="text-align: center;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h4>Education Equality</h4>
                    <p>Bridging the educational gap for every child.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="programs.php">Our Programs</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Follow Us</h4>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Education Equality Initiative. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>