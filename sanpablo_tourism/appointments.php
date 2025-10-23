<?php
include 'db_connect.php';

$appointments = [];
$email_query = '';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_appointments'])) {
    $email_query = $conn->real_escape_string($_POST['email']);
    
    if (!empty($email_query)) {
        // Fetch appointments matching the email
        $sql = "SELECT * FROM appointments WHERE email = '$email_query' ORDER BY appointment_date DESC";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $appointments[] = $row;
            }
        } else {
            $message = "No appointments found for this email address.";
        }
    } else {
        $message = "Please enter your email address to search.";
    }
} else if (isset($_GET['status']) && $_GET['status'] == 'success' && isset($_GET['email'])) {
    // Post-booking success message
    $email_query = $conn->real_escape_string($_GET['email']);
    $message = "Your booking request has been submitted successfully! Check the status below.";
    
    // Fetch the new appointment
    $sql = "SELECT * FROM appointments WHERE email = '$email_query' ORDER BY booked_at DESC LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $appointments[] = $result->fetch_assoc();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - San Pablo Tourism</title>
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
            <li><a href="guides.php">Tourist Guides</a></li>
            <li><a href="appointments.php" class="active">My Appointments</a></li>
            <li><a href="#" class="emergency-link"><i class="fas fa-exclamation-triangle"></i> Emergency</a></li>
            <li><a href="admin_login.php">O</a></li> 
            <li><a href="admin_login.php">Admin</a></li>
        </ul>
    </nav>
    
    <main class="appointment-tracker-content">
        <header class="page-header center-text">
            <h1>My Appointments</h1>
            <p>Track your appointment status by entering your email address</p>
        </header>

        <div class="appointment-search-container">
            <form method="POST" action="appointments.php" class="search-form">
                <div class="form-group email-search-group">
                    <label for="email">Email Address</label>
                    <div class="input-icon-wrapper">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="example@gmail.com" value="<?php echo htmlspecialchars($email_query); ?>" required>
                    </div>
                </div>
                <button type="submit" name="search_appointments" class="search-appointment-button">
                    <i class="fas fa-search"></i> Search My Appointments
                </button>
            </form>
        </div>

        <?php if (!empty($message)): ?>
            <p class="search-message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <?php if (!empty($appointments)): ?>
            <h3 class="results-heading">Your Appointments (<?php echo count($appointments); ?>)</h3>
            
            <?php foreach ($appointments as $apt): 
                $status_class = strtolower($apt['status']);
                $status_message = '';
                if ($status_class === 'pending') {
                    $status_message = "Your appointment is pending admin approval. You will be notified once it is reviewed.";
                    $alert_class = 'alert-warning';
                } elseif ($status_class === 'approved') {
                    $status_message = "Your appointment has been **APPROVED**! Please arrive on time.";
                    $alert_class = 'alert-success';
                } else {
                    $status_message = "Your appointment has been **REJECTED**. Please contact the tourism office for details.";
                    $alert_class = 'alert-danger';
                }
            ?>
            <div class="appointment-details-card">
                <h4 class="attraction-name-display"><?php echo htmlspecialchars($apt['attraction_name']); ?></h4>
                <div class="booking-info-row">
                    <p class="booking-id-text"><i class="fas fa-clock"></i> Booking ID: **<?php echo htmlspecialchars($apt['booking_id']); ?>**</p>
                    <span class="status-badge status-<?php echo $status_class; ?>"><?php echo htmlspecialchars($apt['status']); ?></span>
                </div>
                
                <div class="appointment-alert <?php echo $alert_class; ?>">
                    <?php echo $status_message; ?>
                </div>

                <div class="details-grid-small">
                    <div class="details-column">
                        <h5 class="column-title">Visitor Information</h5>
                        <p><i class="fas fa-user"></i> <?php echo htmlspecialchars($apt['visitor_name']); ?></p>
                        <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($apt['email']); ?></p>
                        <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($apt['contact_number']); ?></p>
                    </div>
                    
                    <div class="details-column">
                        <h5 class="column-title">Visit Details</h5>
                        <p><i class="fas fa-calendar-day"></i> <?php echo date('l, F d, Y', strtotime($apt['appointment_date'])); ?></p>
                        <p><i class="fas fa-users"></i> <?php echo htmlspecialchars($apt['guest_count']); ?> guest</p>
                        <?php if ($apt['guide_name']): ?>
                            <p><i class="fas fa-user-tie"></i> Guide: **<?php echo htmlspecialchars($apt['guide_name']); ?>**</p>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($apt['special_requests'])): ?>
                <div class="special-requests-block">
                    <h5 class="column-title">Special Requests:</h5>
                    <p class="requests-content"><?php echo nl2br(htmlspecialchars($apt['special_requests'])); ?></p>
                </div>
                <?php endif; ?>
                
                <p class="booked-timestamp"><i class="fas fa-history"></i> Booked on: <?php echo date('m/d/Y, h:i:s A', strtotime($apt['booked_at'])); ?></p>
            </div>
            <?php endforeach; ?>

        <?php endif; ?>
    </main>
    
    <?php include 'hotline_data.inc.php'; ?>

</body>
</html>