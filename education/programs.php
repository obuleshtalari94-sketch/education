<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programs - Education Equality Initiative</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/navbar.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Our Programs</h1>
            <p>Comprehensive initiatives to ensure quality education for all</p>
        </div>
    </section>

    <section class="programs-detailed">
        <div class="container">
            <div class="program-detailed">
                <div class="program-content">
                    <h2>Scholarship Program</h2>
                    <p>Our scholarship program provides financial assistance to talented students from low-income families. We believe that financial constraints should never be a barrier to quality education.</p>
                    <h3>Key Features:</h3>
                    <ul>
                        <li>Full and partial scholarships for K-12 and college students</li>
                        <li>Need-based and merit-based awards</li>
                        <li>Annual renewal opportunities</li>
                        <li>Mentorship and academic support included</li>
                    </ul>
                    <a href="scholarships.php" class="btn btn-primary">Apply for Scholarship</a>
                </div>
                <div class="program-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
            </div>
            
            <div class="program-detailed">
                <div class="program-content">
                    <h2>Mentorship Program</h2>
                    <p>Connecting students with experienced professionals who provide guidance, support, and career advice.</p>
                    <h3>Program Benefits:</h3>
                    <ul>
                        <li>One-on-one mentoring sessions</li>
                        <li>Career guidance and college preparation</li>
                        <li>Networking opportunities</li>
                        <li>Personal and professional development</li>
                    </ul>
                    <a href="volunteer.php" class="btn btn-primary">Become a Mentor</a>
                </div>
                <div class="program-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            
            <div class="program-detailed">
                <div class="program-content">
                    <h2>Digital Learning Initiative</h2>
                    <p>Bridging the digital divide by providing technology access and digital literacy training.</p>
                    <h3>What We Offer:</h3>
                    <ul>
                        <li>Laptop and tablet distribution</li>
                        <li>Free internet access programs</li>
                        <li>Digital literacy workshops</li>
                        <li>Online learning resources</li>
                    </ul>
                    <a href="digital-learning.php" class="btn btn-primary">Learn More</a>
                </div>
                <div class="program-icon">
                    <i class="fas fa-laptop-code"></i>
                </div>
            </div>
            
            <div class="program-detailed">
                <div class="program-content">
                    <h2>Community Learning Centers</h2>
                    <p>Establishing learning hubs in underserved communities to provide after-school support and resources.</p>
                    <h3>Services Available:</h3>
                    <ul>
                        <li>Homework help and tutoring</li>
                        <li>Computer and internet access</li>
                        <li>Library resources</li>
                        <li>Extracurricular activities</li>
                    </ul>
                    <a href="volunteer.php" class="btn btn-primary">Volunteer at a Center</a>
                </div>
                <div class="program-icon">
                    <i class="fas fa-school"></i>
                </div>
            </div>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>
</body>
</html>