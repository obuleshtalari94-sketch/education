<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Education Equality Initiative</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/navbar.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>About Us</h1>
            <p>Learn about our mission, vision, and impact</p>
        </div>
    </section>

    <section class="about-mission">
        <div class="container">
            <div class="about-grid">
                <div class="about-content">
                    <h2>Our Mission</h2>
                    <p>To provide quality education opportunities to underprivileged children and bridge the educational inequality gap through innovative programs, scholarships, and community engagement.</p>
                    <h2>Our Vision</h2>
                    <p>A world where every child, regardless of their background, has access to quality education and the opportunity to reach their full potential.</p>
                    <h2>Our Values</h2>
                    <ul class="values-list">
                        <li><i class="fas fa-check-circle"></i> Equity and Inclusion</li>
                        <li><i class="fas fa-check-circle"></i> Transparency and Accountability</li>
                        <li><i class="fas fa-check-circle"></i> Innovation in Education</li>
                        <li><i class="fas fa-check-circle"></i> Community Collaboration</li>
                    </ul>
                </div>
                <div class="about-image">
                    <img src="students.jpg" alt="Students learning">
                </div>
            </div>
        </div>
    </section>

    <section class="team-section">
        <div class="container">
            <h2>Our Leadership Team</h2>
            <div class="team-grid">
                <div class="team-member">
                    <img src="satish.jpg" alt="Team Member">
                    <h3>D.Venkata Sathish Reddy</h3>
                    <p>Founder & Executive Director</p>
                </div>
                <div class="team-member">
                    <img src="obulesh.jpg" alt="Team Member">
                    <h3>obulesh</h3>
                    <p>Program Director</p>
                </div>
                <div class="team-member">
                    <img src="vamsi.jpg" alt="Team Member">
                    <h3>Y.vamsi</h3>
                    <p>Education Specialist</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>
</body>
</html>