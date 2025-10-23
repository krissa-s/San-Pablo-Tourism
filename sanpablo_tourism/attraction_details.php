<?php
include 'db_connect.php';

$attraction_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($attraction_id === 0) {
    header("Location: attractions.php");
    exit();
}

// 1. Fetch Attraction Details
$attraction = null;
$sql = "SELECT * FROM attractions WHERE id = $attraction_id";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    $attraction = $result->fetch_assoc();
} else {
    // Attraction not found
    header("Location: attractions.php");
    exit();
}

// Extract tags for famous_for
$famous_for_tags = explode(',', $attraction['famous_for']);

// 2. Fetch Recommended Guides (Simple join logic: show all verified guides)
$recommended_guides = [];
$sql_guides = "SELECT id, name, experience, rating, languages, specializations, image_file, status FROM guides WHERE status = 'Verified' LIMIT 2";
$result_guides = $conn->query($sql_guides);
if ($result_guides) {
    while ($row = $result_guides->fetch_assoc()) {
        $row['specializations'] = explode(',', $row['specializations']);
        $recommended_guides[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($attraction['name']); ?> - San Pablo Tourism</title>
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
            <li><a href="attractions.php" class="active">Attractions</a></li>
            <li><a href="guides.php">Tourist Guides</a></li>
            <li><a href="appointments.php">My Appointments</a></li>
            <li><a href="#" class="emergency-link"><i class="fas fa-exclamation-triangle"></i> Emergency</a></li>
            <li><a href="admin_login.php">O</a></li> 
            <li><a href="admin_login.php">Admin</a></li>
        </ul>
    </nav>
    
    <div class="attraction-hero" style="background-image: url('<?php echo htmlspecialchars($attraction['image_file']); ?>');">
        <div class="hero-overlay">
            <h1><?php echo htmlspecialchars($attraction['name']); ?></h1>
            <p><?php echo htmlspecialchars($attraction['location']); ?></p>
        </div>
    </div>

    <main class="attraction-details-content">
        <a href="attractions.php" class="back-link"><i class="fas fa-arrow-left"></i> Back</a>

        <div class="details-grid">
            
            <div class="details-main-column">
                
                <section class="about-section detail-card">
                    <h2>About This Place</h2>
                    <p><?php echo nl2br(htmlspecialchars($attraction['description'])); ?></p>
                    
                    <h3 class="subsection-title">Famous For</h3>
                    <div class="tag-list">
                        <?php foreach ($famous_for_tags as $tag): ?>
                            <span class="detail-tag"><?php echo htmlspecialchars(trim($tag)); ?></span>
                        <?php endforeach; ?>
                    </div>
                </section>
                
                <section class="recommended-guides-section">
                    <h2 class="subsection-title">Recommended Tourist Guides</h2>
                    <?php if (!empty($recommended_guides)): ?>
                        <?php foreach ($recommended_guides as $guide): ?>
                            <div class="guide-card-inline">
                                <img src="<?php echo htmlspecialchars($guide['image_file']); ?>" alt="<?php echo htmlspecialchars($guide['name']); ?>" class="guide-photo">
                                <div class="guide-info">
                                    <h4><?php echo htmlspecialchars($guide['name']); ?> <span class="verified-badge"><i class="fas fa-check-circle"></i> Verified</span></h4>
                                    <p><?php echo htmlspecialchars($guide['experience']); ?> • <?php echo htmlspecialchars($guide['languages']); ?></p>
                                    <p class="rating-info"><i class="fas fa-star"></i> <?php echo htmlspecialchars($guide['rating']); ?></p>
                                    <div class="specialization-tags">
                                        <?php foreach ($guide['specializations'] as $spec): ?>
                                            <span class="small-tag"><?php echo htmlspecialchars(trim($spec)); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <a href="book_appointment.php?attraction=<?php echo $attraction_id; ?>&guide=<?php echo $guide['id']; ?>" class="book-with-guide-btn">Book with Guide</a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="no-data-message">No verified tourist guides available for this location yet.</p>
                    <?php endif; ?>
                </section>

            </div>

            <div class="details-sidebar">
                
                <section class="visit-info-section detail-card">
                    <h2>Visit Information</h2>
                    <p class="info-line"><i class="fas fa-map-marker-alt"></i> **Location**<br><?php echo htmlspecialchars($attraction['location']); ?></p>
                    <p class="info-line"><i class="fas fa-clock"></i> **Opening Hours**<br><?php echo htmlspecialchars($attraction['opening_hours']); ?></p>
                    <p class="info-line"><i class="fas fa-peso-sign"></i> **Entry Fee**<br>₱<?php echo htmlspecialchars($attraction['price']); ?> per person</p>
                    <p class="info-line"><i class="fas fa-phone"></i> **Contact Number**<br><?php echo htmlspecialchars($attraction['contact_number']); ?></p>
                </section>
                
                <section class="booking-cta-section detail-card">
                    <h3>Plan Your Visit</h3>
                    <p><i class="fas fa-calendar-alt"></i> Book an appointment today</p>
                    <a href="book_appointment.php?attraction=<?php echo $attraction_id; ?>" class="book-appointment-button">
                        <i class="fas fa-book"></i> Book Appointment
                    </a>
                </section>

            </div>
        </div>
    </main>
    
    <?php include 'hotline_data.inc.php'; ?>

</body>
</html>