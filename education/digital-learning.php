<?php
require_once 'config/database.php';

// Get learning resources
$resources_query = "SELECT * FROM learning_resources ORDER BY created_at DESC LIMIT 6";
$resources_result = $conn->query($resources_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Learning - Education Equality Initiative</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/navbar.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Digital Learning Initiative</h1>
            <p>Bridging the digital divide through technology and innovation</p>
        </div>
    </section>

    <section class="digital-learning-content">
        <div class="container">
            <div class="initiative-overview">
                <h2>Our Digital Learning Program</h2>
                <p>In today's digital age, access to technology is crucial for educational success. Our Digital Learning Initiative provides students with the tools, resources, and skills they need to thrive in a technology-driven world.</p>
            </div>
            
            <div class="program-components">
                <div class="component">
                    <i class="fas fa-laptop"></i>
                    <h3>Device Distribution</h3>
                    <p>Providing laptops and tablets to students who lack access to technology at home</p>
                </div>
                <div class="component">
                    <i class="fas fa-wifi"></i>
                    <h3>Internet Access</h3>
                    <p>Subsidized internet connections for low-income families</p>
                </div>
                <div class="component">
                    <i class="fas fa-chalkboard-user"></i>
                    <h3>Online Tutoring</h3>
                    <p>Free online tutoring sessions in core subjects</p>
                </div>
                <div class="component">
                    <i class="fas fa-code"></i>
                    <h3>Coding Workshops</h3>
                    <p>Introduction to programming and digital skills</p>
                </div>
            </div>
            
            <div class="resources-section">
                <h2>Free Learning Resources</h2>
                <div class="resources-grid">
                    <?php if ($resources_result->num_rows > 0): ?>
                        <?php while($resource = $resources_result->fetch_assoc()): ?>
                        <div class="resource-card">
                            <div class="resource-icon">
                                <i class="fas fa-<?php echo $resource['resource_type'] == 'video' ? 'video' : ($resource['resource_type'] == 'article' ? 'file-alt' : 'book'); ?>"></i>
                            </div>
                            <h3><?php echo htmlspecialchars($resource['title']); ?></h3>
                            <p><?php echo htmlspecialchars($resource['description']); ?></p>
                            <a href="<?php echo htmlspecialchars($resource['url']); ?>" class="btn-link" target="_blank">Access Resource →</a>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>More resources coming soon!</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="get-involved">
                <h2>Get Involved</h2>
                <div class="involvement-options">
                    <div class="option">
                        <i class="fas fa-laptop-code"></i>
                        <h3>Donate Devices</h3>
                        <p>Donate new or gently used laptops and tablets</p>
                        <a href="contact.php" class="btn btn-outline">Learn More</a>
                    </div>
                    <div class="option">
                        <i class="fas fa-chalkboard-user"></i>
                        <h3>Become an Online Tutor</h3>
                        <p>Volunteer to tutor students online</p>
                        <a href="volunteer.php" class="btn btn-outline">Apply Now</a>
                    </div>
                    <div class="option">
                        <i class="fas fa-hand-holding-usd"></i>
                        <h3>Sponsor Internet Access</h3>
                        <p>Help a family get connected</p>
                        <a href="donate.php" class="btn btn-outline">Donate</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>
</body>
</html>