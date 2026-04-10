<?php
require_once 'config/database.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get user's scholarship applications
$scholarships_query = "SELECT sa.*, s.title, s.amount, s.deadline 
                       FROM scholarship_applications sa 
                       JOIN scholarships s ON sa.scholarship_id = s.id 
                       WHERE sa.user_id = ? 
                       ORDER BY sa.application_date DESC";
$stmt = $conn->prepare($scholarships_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$scholarships_result = $stmt->get_result();

// Get user's volunteer applications
$volunteer_query = "SELECT * FROM volunteer_applications WHERE email = ? ORDER BY applied_at DESC";
$stmt2 = $conn->prepare($volunteer_query);
$stmt2->bind_param("s", $_SESSION['user_email']);
$stmt2->execute();
$volunteer_result = $stmt2->get_result();

// Get user's donations
$donations_query = "SELECT * FROM donations WHERE donor_email = ? ORDER BY donation_date DESC LIMIT 5";
$stmt3 = $conn->prepare($donations_query);
$stmt3->bind_param("s", $_SESSION['user_email']);
$stmt3->execute();
$donations_result = $stmt3->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Education Equality Initiative</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/navbar.php'; ?>
    
    <section class="dashboard-section">
        <div class="container">
            <div class="dashboard-header">
                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
                <p>Track your contributions and applications</p>
            </div>
            
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <div class="card-header">
                        <i class="fas fa-graduation-cap"></i>
                        <h3>Scholarship Applications</h3>
                    </div>
                    <div class="card-body">
                        <?php if($scholarships_result->num_rows > 0): ?>
                            <div class="applications-list">
                                <?php while($app = $scholarships_result->fetch_assoc()): ?>
                                <div class="application-item">
                                    <h4><?php echo htmlspecialchars($app['title']); ?></h4>
                                    <p>Amount: $<?php echo number_format($app['amount'], 2); ?></p>
                                    <p>Status: 
                                        <span class="status-badge status-<?php echo $app['status']; ?>">
                                            <?php echo ucfirst($app['status']); ?>
                                        </span>
                                    </p>
                                    <small>Applied: <?php echo date('M d, Y', strtotime($app['application_date'])); ?></small>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <p>You haven't applied for any scholarships yet.</p>
                            <a href="scholarships.php" class="btn btn-primary btn-sm">Browse Scholarships</a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <div class="card-header">
                        <i class="fas fa-hands-helping"></i>
                        <h3>Volunteer Applications</h3>
                    </div>
                    <div class="card-body">
                        <?php if($volunteer_result->num_rows > 0): ?>
                            <div class="applications-list">
                                <?php while($vol = $volunteer_result->fetch_assoc()): ?>
                                <div class="application-item">
                                    <p><strong>Applied on:</strong> <?php echo date('M d, Y', strtotime($vol['applied_at'])); ?></p>
                                    <p>Status: 
                                        <span class="status-badge status-<?php echo $vol['status']; ?>">
                                            <?php echo ucfirst($vol['status']); ?>
                                        </span>
                                    </p>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <p>You haven't applied to volunteer yet.</p>
                            <a href="volunteer.php" class="btn btn-primary btn-sm">Apply to Volunteer</a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <div class="card-header">
                        <i class="fas fa-donate"></i>
                        <h3>Recent Donations</h3>
                    </div>
                    <div class="card-body">
                        <?php if($donations_result->num_rows > 0): ?>
                            <div class="donations-list">
                                <?php while($donation = $donations_result->fetch_assoc()): ?>
                                <div class="donation-item">
                                    <p><strong>$<?php echo number_format($donation['amount'], 2); ?></strong></p>
                                    <p>Date: <?php echo date('M d, Y', strtotime($donation['donation_date'])); ?></p>
                                    <p>Status: <?php echo ucfirst($donation['status']); ?></p>
                                </div>
                                <?php endwhile; ?>
                            </div>
                        <?php else: ?>
                            <p>You haven't made any donations yet.</p>
                            <a href="donate.php" class="btn btn-primary btn-sm">Make a Donation</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <?php include 'components/footer.php'; ?>
</body>
</html>