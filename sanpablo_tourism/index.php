<?php
include 'db_connect.php';

// Fetch a few featured attractions
$featured_attractions = [];
$sql = "SELECT id, name, description, image_file, location, price, opening_hours FROM attractions LIMIT 3";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $featured_attractions[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>San Pablo Tourism - Seven Lakes City</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <nav class="navbar">
        <div class="logo">
            <span class="sp">SP</span> San Pablo Tourism
        </div>
        <ul class="nav-links">
            <li><a href="index.php" class="active"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="attractions.php">Attractions</a></li>
            <li><a href="guides.php">Tourist Guides</a></li>
            <li><a href="appointments.php">My Appointments</a></li>
            <li><a href="#" class="emergency-link"><i class="fas fa-exclamation-triangle"></i> Emergency</a></li>
            <li><a href="admin_login.php">Admin</a></li>
        </ul>
    </nav>
    
    <section class="hero-section">
        <div class="hero-content">
        <h1>Welcome to San Pablo City</h1>
            <p>Discover the beauty of the Seven Lakes and explore the rich history and culture of San Pablo, Laguna.</p>
        </div>
    </section>

    <section class="stats-section">
        <div class="stat-boxes">
            <div class="stat-box">
                <h2>7+</h2>
                <p>Famous Lakes</p>
            </div>
            <div class="stat-box">
                <h2>10+</h2>
                <p>Attractions</p>
            </div>
            <div class="stat-box">
                <h2>5+</h2>
                <p>Verified Guides</p>
            </div>
            <div class="stat-box">
                <h2>24/7</h2>
                <p>Support</p>
            </div>
        </div>
        
        <h2 class="section-title">Why Visit San Pablo City?</h2>
        <div class="why-visit-grid">
            <div class="why-card">
                <div class="icon-circle natural-icon"><i class="fas fa-map-marker-alt"></i></div>
                <h3>Natural Beauty</h3>
                <p>Home to the famous Seven Lakes, each with unique characteristics and stunning views.</p>
            </div>
            <div class="why-card">
                <div class="icon-circle history-icon"><i class="fas fa-clock"></i></div>
                <h3>Rich History</h3>
                <p>Explore centuries-old churches and heritage sites that tell the story of our city.</p>
            </div>
            <div class="why-card">
                <div class="icon-circle affordable-icon"><i class="fas fa-dollar-sign"></i></div>
                <h3>Affordable</h3>
                <p>Experience world-class tourism without breaking the bank, with most attractions under ₱200.</p>
            </div>
        </div>
    </section>


    <?php include 'hotline_data.inc.php'; ?>

</body>
</html>