<?php
require_once 'config/database.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $availability = sanitize($_POST['availability']);
    $skills = sanitize($_POST['skills']);
    $motivation = sanitize($_POST['motivation']);
    
    $sql = "INSERT INTO volunteer_applications (full_name, email, phone, availability, skills, motivation) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $full_name, $email, $phone, $availability, $skills, $motivation);
    
    if ($stmt->execute()) {
        $message = "Thank you for applying to volunteer! We'll contact you within 3-5 business days.";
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
    <title>Volunteer - Education Equality Initiative</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/navbar.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Become a Volunteer</h1>
            <p>Join our mission to make education accessible for all</p>
        </div>
    </section>

    <section class="volunteer-section">
        <div class="container">
            <?php if($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="volunteer-grid">
                <div class="volunteer-form-container">
                    <h2>Volunteer Application</h2>
                    <form method="POST" action="" class="volunteer-form">
                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone *</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="availability">Availability *</label>
                            <select id="availability" name="availability" required>
                                <option value="">Select availability</option>
                                <option value="weekdays">Weekdays</option>
                                <option value="weekends">Weekends</option>
                                <option value="evenings">Evenings</option>
                                <option value="flexible">Flexible</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="skills">Skills & Expertise *</label>
                            <textarea id="skills" name="skills" rows="3" required><?php echo isset($_POST['skills']) ? htmlspecialchars($_POST['skills']) : ''; ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="motivation">Why do you want to volunteer? *</label>
                            <textarea id="motivation" name="motivation" rows="4" required><?php echo isset($_POST['motivation']) ? htmlspecialchars($_POST['motivation']) : ''; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block">Submit Application</button>
                    </form>
                </div>
                
                <div class="volunteer-info">
                    <h3>Volunteer Opportunities</h3>
                    <div class="opportunity">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <h4>Teaching Assistant</h4>
                        <p>Help students with their studies and homework</p>
                    </div>
                    <div class="opportunity">
                        <i class="fas fa-laptop-code"></i>
                        <h4>Digital Literacy Mentor</h4>
                        <p>Teach basic computer skills to students</p>
                    </div>
                    <div class="opportunity">
                        <i class="fas fa-hand-holding-heart"></i>
                        <h4>Fundraising Support</h4>
                        <p>Help organize fundraising events</p>
                    </div>
                    <div class="opportunity">
                        <i class="fas fa-pen-fancy"></i>
                        <h4>Content Creator</h4>
                        <p>Create educational content and materials</p>
                    </div>
                    
                    <div class="requirements">
                        <h3>Requirements</h3>
                        <ul>
                            <li>Minimum commitment of 5 hours per week</li>
                            <li>Passion for education and social impact</li>
                            <li>Background check for certain roles</li>
                            <li>Online training completion</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>
</body>
</html>