<?php
require_once 'config/database.php';

$stories_query = "SELECT * FROM success_stories WHERE status = 'active' ORDER BY created_at DESC";
$stories_result = $conn->query($stories_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success Stories - Education Equality Initiative</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/navbar.php'; ?>

    <section class="page-header">
        <div class="container">
            <h1>Success Stories</h1>
            <p>Real stories of transformation through education</p>
        </div>
    </section>

    <section class="stories-section">
        <div class="container">
            <div class="stories-grid">
                <?php if ($stories_result->num_rows > 0): ?>
                    <?php while($story = $stories_result->fetch_assoc()): ?>
                    <div class="story-card-large">
                        <?php if($story['image_path']): ?>
                        <div class="story-image">
                            <img src="<?php echo htmlspecialchars($story['image_path']); ?>" alt="<?php echo htmlspecialchars($story['student_name']); ?>">
                        </div>
                        <?php endif; ?>
                        <div class="story-details">
                            <h2><?php echo htmlspecialchars($story['student_name']); ?></h2>
                            <p class="achievement-badge"><?php echo htmlspecialchars($story['achievement']); ?></p>
                            <div class="story-text">
                                <i class="fas fa-quote-left"></i>
                                <p><?php echo nl2br(htmlspecialchars($story['story'])); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="no-stories">More success stories coming soon!</p>
                <?php endif; ?>
            </div>
            
            <div class="share-story">
                <h2>Share Your Success Story</h2>
                <p>Have you been impacted by our programs? Share your story to inspire others!</p>
                <a href="contact.php" class="btn btn-primary">Share Your Story</a>
            </div>
        </div>
    </section>

    <?php include 'components/footer.php'; ?>
</body>
</html>