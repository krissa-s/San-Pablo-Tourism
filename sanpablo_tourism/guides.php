<?php
include 'db_connect.php';

// Fetch all verified guides
$guides = [];
$sql = "SELECT * FROM guides WHERE status = 'Verified' ORDER BY rating DESC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $row['specializations'] = explode(',', $row['specializations']);
        $guides[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verified Tourist Guides - San Pablo Tourism</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <nav class="navbar">
        <div class="logo">
            <span class="sp">SP</span> San Pablo Tourism
        </div>
        <ul class="nav-links">
            <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="attractions.php">Attractions</a></li>
            <li><a href="guides.php" class="active">Tourist Guides</a></li>
            <li><a href="appointments.php">My Appointments</a></li>
            <li><a href="#" class="emergency-link"><i class="fas fa-exclamation-triangle"></i> Emergency</a></li>
            <li><a href="admin_login.php">Admin</a></li>
        </ul>
    </nav>
    
    <main class="guides-page-content">
        <header class="page-header">
            <h1>Verified Tourist Guides</h1>
            <p>Professional and certified guides to make your San Pablo experience unforgettable</p>
        </header>

        <div class="why-book-guide-block">
            <h3><i class="fas fa-question-circle"></i> Why Book a Verified Guide?</h3>
            <ul>
                <li>Certified and background-checked professionals</li>
                <li>Expert knowledge of local attractions and history</li>
                <li>Safe and reliable tour experiences</li>
                <li>Support local tourism economy</li>
            </ul>
        </div>
        
        <div class="guides-grid">
            <?php if (!empty($guides)): ?>
                <?php foreach ($guides as $guide): ?>
                    <div class="guide-card-grid">
                        <div class="guide-card-media">
                            <img src="<?php echo htmlspecialchars($guide['image_file']); ?>" alt="<?php echo htmlspecialchars($guide['name']); ?>">
                            <span class="verified-badge top-right"><i class="fas fa-check-circle"></i> Verified</span>
                        </div>
                        <div class="guide-card-content">
                            <h4><?php echo htmlspecialchars($guide['name']); ?></h4>
                            <p class="rating-info"><i class="fas fa-star"></i> **<?php echo htmlspecialchars($guide['rating']); ?>** • <?php echo htmlspecialchars($guide['experience']); ?></p>
                            <p class="languages-info"><i class="fas fa-globe"></i> <?php echo htmlspecialchars($guide['languages']); ?></p>
                            
                            <h5 class="specialization-heading">Specializations:</h5>
                            <div class="specialization-tags">
                                <?php foreach ($guide['specializations'] as $spec): ?>
                                    <span class="small-tag"><?php echo htmlspecialchars(trim($spec)); ?></span>
                                <?php endforeach; ?>
                            </div>

                            <p class="contact-info"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($guide['contact_number']); ?></p>
                        </div>
                        <a href="book_appointment.php?guide=<?php echo $guide['id']; ?>" class="book-guide-btn-full">Book This Guide</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-data-message full-width">
                    <p>No verified tourist guides available at this time.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'hotline_data.inc.php'; ?>

</body>
</html>