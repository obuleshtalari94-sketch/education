<?php
require_once 'config/database.php';

// Get success stories for display
$stories_query = "SELECT * FROM success_stories WHERE status = 'active' ORDER BY created_at DESC LIMIT 3";
$stories_result = $conn->query($stories_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Education Equality Initiative - Bridging the Gap</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="hero" style="background: linear-gradient(rgba(13, 124, 249, 0.96), rgba(52, 94, 246, 0.6)), url('equal opportunities.jpg'); background-size: cover; background-position: center;">
        <div class="hero-content">
            <h1>Education for Every Child</h1>
            <p>Breaking barriers, building futures - because every child deserves quality education</p>
            <div class="hero-buttons">
                <a href="donate.php" class="btn btn-primary">Donate Now</a>
                <a href="volunteer.php" class="btn btn-secondary">Become a Volunteer</a>
            </div>
        </div>
    </section>

    <!-- Impact Stats -->
    <section class="stats">
        <div class="container">
            <div class="stat-box">
                <i class="fas fa-graduation-cap"></i>
                <h3>10,000+</h3>
                <p>Students Supported</p>
            </div>
            <div class="stat-box">
                <i class="fas fa-chalkboard-user"></i>
                <h3>500+</h3>
                <p>Active Teachers</p>
            </div>
            <div class="stat-box">
                <i class="fas fa-school"></i>
                <h3>250+</h3>
                <p>Partner Schools</p>
            </div>
            <div class="stat-box">
                <i class="fas fa-hand-holding-heart"></i>
                <h3>$2M+</h3>
                <p>Scholarships Granted</p>
            </div>
        </div>
    </section>

    <!-- Featured Programs -->
    <section class="featured-programs">
        <div class="container">
            <h2>Our Key Programs</h2>
            <div class="program-cards">
                <div class="card">
                    <i class="fas fa-book"></i>
                    <h3>Scholarship Program</h3>
                    <p>Providing financial support to deserving students from low-income families</p>
                    <a href="scholarships.php" class="btn-link">Learn More →</a>
                </div>
                <div class="card">
                    <i class="fas fa-laptop-code"></i>
                    <h3>Digital Learning</h3>
                    <p>Bridging the digital divide with technology and resources</p>
                    <a href="digital-learning.php" class="btn-link">Learn More →</a>
                </div>
                <div class="card">
                    <i class="fas fa-users"></i>
                    <h3>Mentorship Program</h3>
                    <p>Connecting students with industry professionals for guidance</p>
                    <a href="programs.php" class="btn-link">Learn More →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Stories -->
    <section class="success-stories">
        <div class="container">
            <h2>Success Stories</h2>
            <div class="stories-slider">
                <?php while($story = $stories_result->fetch_assoc()): ?>
                <div class="story-card">
                    <div class="story-content">
                        <i class="fas fa-quote-left"></i>
                        <p><?php echo htmlspecialchars($story['story']); ?></p>
                        <h4><?php echo htmlspecialchars($story['student_name']); ?></h4>
                        <p class="achievement"><?php echo htmlspecialchars($story['achievement']); ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <div class="text-center">
                <a href="success-stories.php" class="btn btn-outline">View All Stories</a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Join Us in Making Education Accessible</h2>
            <p>Together we can create a world where every child has access to quality education</p>
            <a href="donate.php" class="btn btn-primary">Support Our Cause</a>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>
</body>
</html>