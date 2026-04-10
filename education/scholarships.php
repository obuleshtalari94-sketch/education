<?php
require_once 'config/database.php';

$application_message = '';
$application_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['apply_scholarship'])) {
    if (!isLoggedIn()) {
        $application_error = 'Please <a href="login.php">login</a> to apply for scholarships.';
    } else {
        $scholarship_id = intval($_POST['scholarship_id']);
        $user_id = $_SESSION['user_id'];
        
        // Check if already applied
        $check_sql = "SELECT id FROM scholarship_applications WHERE user_id = ? AND scholarship_id = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ii", $user_id, $scholarship_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $application_error = 'You have already applied for this scholarship.';
        } else {
            $sql = "INSERT INTO scholarship_applications (user_id, scholarship_id, status) VALUES (?, ?, 'pending')";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $user_id, $scholarship_id);
            
            if ($stmt->execute()) {
                $application_message = 'Application submitted successfully! We will contact you soon.';
            } else {
                $application_error = 'Something went wrong. Please try again.';
            }
        }
    }
}

// Get all active scholarships
$sql = "SELECT * FROM scholarships WHERE status = 'active' ORDER BY deadline ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholarships - Education Equality Initiative</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/navbar.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Scholarship Programs</h1>
            <p>Financial support for deserving students</p>
        </div>
    </section>

    <section class="scholarships-section">
        <div class="container">
            <?php if($application_message): ?>
                <div class="alert alert-success"><?php echo $application_message; ?></div>
            <?php endif; ?>
            <?php if($application_error): ?>
                <div class="alert alert-error"><?php echo $application_error; ?></div>
            <?php endif; ?>
            
            <div class="scholarships-grid">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($scholarship = $result->fetch_assoc()): ?>
                    <div class="scholarship-card">
                        <div class="scholarship-header">
                            <h3><?php echo htmlspecialchars($scholarship['title']); ?></h3>
                            <div class="amount">$<?php echo number_format($scholarship['amount'], 2); ?></div>
                        </div>
                        <div class="scholarship-body">
                            <p><?php echo htmlspecialchars($scholarship['description']); ?></p>
                            <div class="eligibility">
                                <strong>Eligibility:</strong>
                                <p><?php echo htmlspecialchars($scholarship['eligibility_criteria']); ?></p>
                            </div>
                            <div class="deadline">
                                <strong>Deadline:</strong> <?php echo date('F d, Y', strtotime($scholarship['deadline'])); ?>
                            </div>
                        </div>
                        <div class="scholarship-footer">
                            <form method="POST" action="">
                                <input type="hidden" name="scholarship_id" value="<?php echo $scholarship['id']; ?>">
                                <button type="submit" name="apply_scholarship" class="btn btn-primary">Apply Now</button>
                            </form>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="no-scholarships">No active scholarships at the moment. Please check back later.</p>
                <?php endif; ?>
            </div>
            
            <div class="scholarship-info">
                <h3>How to Apply</h3>
                <ol>
                    <li>Create an account or login to your existing account</li>
                    <li>Review the scholarship requirements carefully</li>
                    <li>Click "Apply Now" on your chosen scholarship</li>
                    <li>Submit required documents (will be requested via email)</li>
                    <li>Wait for confirmation and further instructions</li>
                </ol>
                
                <div class="additional-info">
                    <i class="fas fa-question-circle"></i>
                    <p>Have questions about our scholarship programs? <a href="contact.php">Contact us</a> for more information.</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>
</body>
</html>