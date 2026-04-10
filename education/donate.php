<?php
require_once 'config/database.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $donor_name = sanitize($_POST['donor_name']);
    $donor_email = sanitize($_POST['donor_email']);
    $amount = floatval($_POST['amount']);
    $payment_method = sanitize($_POST['payment_method']);
    $message_text = sanitize($_POST['message']);
    $transaction_id = 'TXN' . time() . rand(1000, 9999);
    
    $sql = "INSERT INTO donations (donor_name, donor_email, amount, payment_method, transaction_id, message) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdsss", $donor_name, $donor_email, $amount, $payment_method, $transaction_id, $message_text);
    
    if ($stmt->execute()) {
        $message = "Thank you for your generous donation of $" . number_format($amount, 2) . "! Your transaction ID is: " . $transaction_id;
        // Clear form data
        $_POST = array();
    } else {
        $error = "Something went wrong. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate - Education Equality Initiative</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/navbar.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Make a Donation</h1>
            <p>Your support transforms lives through education</p>
        </div>
    </section>

    <section class="donate-section">
        <div class="container">
            <?php if($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="donate-grid">
                <div class="donate-form-container">
                    <h2>Donation Form</h2>
                    <form method="POST" action="" class="donate-form">
                        <div class="form-group">
                            <label for="donor_name">Full Name *</label>
                            <input type="text" id="donor_name" name="donor_name" value="<?php echo isset($_POST['donor_name']) ? htmlspecialchars($_POST['donor_name']) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="donor_email">Email *</label>
                            <input type="email" id="donor_email" name="donor_email" value="<?php echo isset($_POST['donor_email']) ? htmlspecialchars($_POST['donor_email']) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="amount">Donation Amount *</label>
                            <select id="amount" name="amount" required>
                                <option value="">Select amount</option>
                                <option value="25">$25</option>
                                <option value="50">$50</option>
                                <option value="100">$100</option>
                                <option value="250">$250</option>
                                <option value="500">$500</option>
                                <option value="1000">$1000</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="payment_method">Payment Method *</label>
                            <select id="payment_method" name="payment_method" required>
                                <option value="">Select payment method</option>
                                <option value="credit_card">Credit Card</option>
                                <option value="paypal">PayPal</option>
                                <option value="bank_transfer">Bank Transfer</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Message (Optional)</label>
                            <textarea id="message" name="message" rows="4"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block">Donate Now</button>
                    </form>
                </div>
                
                <div class="donate-info">
                    <h3>Why Donate?</h3>
                    <div class="impact-stats">
                        <div class="impact-item">
                            <i class="fas fa-book"></i>
                            <p>$50 provides books for one student for a year</p>
                        </div>
                        <div class="impact-item">
                            <i class="fas fa-laptop"></i>
                            <p>$250 provides a digital learning tablet</p>
                        </div>
                        <div class="impact-item">
                            <i class="fas fa-graduation-cap"></i>
                            <p>$1000 sponsors a student's full education for a year</p>
                        </div>
                    </div>
                    
                    <div class="tax-info">
                        <i class="fas fa-file-invoice-dollar"></i>
                        <p>All donations are tax-deductible. You will receive a receipt for your records.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>
</body>
</html>