<?php
include 'db_connect.php';

// --- 1. Get Attraction and Guide IDs from URL ---
$attraction_id = isset($_GET['attraction']) ? intval($_GET['attraction']) : null;
$guide_id = isset($_GET['guide']) ? intval($_GET['guide']) : null;

$attraction_name = 'Selected Attraction';
$guide_name = null;
$message = '';

// --- 2. Fetch Attraction Data ---
if ($attraction_id) {
    $sql_attraction = "SELECT name FROM attractions WHERE id = $attraction_id";
    $result_attraction = $conn->query($sql_attraction);
    if ($result_attraction && $result_attraction->num_rows > 0) {
        $attraction_name = htmlspecialchars($result_attraction->fetch_assoc()['name']);
    } else {
        $attraction_id = null; // Reset if invalid ID
        $message = "Error: Invalid attraction selected.";
    }
}

// --- 3. Fetch Guide Data (if applicable) ---
if ($guide_id) {
    $sql_guide = "SELECT name FROM guides WHERE id = $guide_id";
    $result_guide = $conn->query($sql_guide);
    if ($result_guide && $result_guide->num_rows > 0) {
        $guide_name = htmlspecialchars($result_guide->fetch_assoc()['name']);
    } else {
        $guide_id = null; // Reset if invalid ID
        $message .= " Error: Invalid guide selected.";
    }
}

// --- 4. Handle Form Submission (POST to self) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_booking'])) {
    
    // Generate a unique booking ID
    $booking_id = "APT-" . time() . mt_rand(100, 999);
    
    // Sanitize user inputs
    $email = $conn->real_escape_string($_POST['email']);
    $visitor_name = $conn->real_escape_string($_POST['full_name']);
    $contact_number = $conn->real_escape_string($_POST['phone_number']);
    $appointment_date = $conn->real_escape_string($_POST['visit_date']);
    $guest_count = intval($_POST['guest_count']);
    $special_requests = $conn->real_escape_string($_POST['special_requests']);
    
    // Get the attraction/guide names used for the booking entry
    $booked_attraction = $conn->real_escape_string($_POST['attraction_name']);
    $booked_guide = !empty($_POST['guide_name']) ? $conn->real_escape_string($_POST['guide_name']) : NULL;
    
    if (empty($booked_attraction) || empty($email) || empty($visitor_name) || empty($appointment_date) || $guest_count <= 0) {
        $message = "error|Please fill in all required fields and ensure the guest count is valid.";
    } else {
        // Build the SQL query
        $sql = "INSERT INTO appointments (booking_id, email, visitor_name, contact_number, attraction_name, guide_name, appointment_date, guest_count, special_requests, status) 
                VALUES ('$booking_id', '$email', '$visitor_name', '$contact_number', '$booked_attraction', " . 
                ($booked_guide ? "'$booked_guide'" : "NULL") . ", '$appointment_date', $guest_count, '$special_requests', 'Pending')";
        
        if ($conn->query($sql) === TRUE) {
            // Redirect to appointment page with the new booking ID
            header("Location: appointments.php?status=success&email=" . urlencode($email));
            exit();
        } else {
            $message = "error|Error submitting appointment: " . $conn->error;
        }
    }
}

$conn->close();

$status_parts = explode('|', $message);
$status_type = $status_parts[0];
$status_message = isset($status_parts[1]) ? $status_parts[1] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Visit - San Pablo Tourism</title>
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
    
    <main class="booking-page-content">
        
        <div class="booking-container">
            <a href="javascript:history.back()" class="back-link"><i class="fas fa-arrow-left"></i> Back</a>

            <div class="form-wrapper">
                <header class="booking-header">
                    <h1>Book Your Visit</h1>
                    <p>Fill out the form below to schedule your visit to <?php echo $attraction_name; ?></p>
                </header>
                
                <?php if (!empty($status_message)): ?>
                    <div class="submission-alert alert-<?php echo $status_type; ?>">
                        <i class="fas fa-<?php echo ($status_type == 'success' ? 'check-circle' : 'exclamation-circle'); ?>"></i>
                        <?php echo htmlspecialchars($status_message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="book_appointment.php" class="booking-form">
                    <input type="hidden" name="submit_booking" value="1">
                    
                    <input type="hidden" name="attraction_name" value="<?php echo $attraction_name; ?>">
                    <?php if ($guide_name): ?>
                        <input type="hidden" name="guide_name" value="<?php echo $guide_name; ?>">
                    <?php endif; ?>

                    <fieldset class="form-section">
                        <legend>Selected Visit</legend>
                        <div class="selected-info-block attraction-block">
                            <label>Selected Attraction</label>
                            <p><?php echo $attraction_name; ?></p>
                        </div>
                        <?php if ($guide_name): ?>
                        <div class="selected-info-block guide-block">
                            <label>Selected Tourist Guide</label>
                            <p><i class="fas fa-user-tie"></i> **<?php echo $guide_name; ?>**</p>
                            <p class="small-text">Note: Booking a guide is subject to their availability and confirmation.</p>
                        </div>
                        <?php endif; ?>
                    </fieldset>


                    <fieldset class="form-section">
                        <legend>Personal Information</legend>
                        
                        <div class="form-group">
                            <label for="full_name">Full Name*</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-user"></i>
                                <input type="text" id="full_name" name="full_name" placeholder="Juan Dela Cruz" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address*</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" placeholder="juan@example.com" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone_number">Phone Number*</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-phone"></i>
                                <input type="text" id="phone_number" name="phone_number" placeholder="+63 917 123 4567" required>
                            </div>
                        </div>
                    </fieldset>
                    
                    <fieldset class="form-section">
                        <legend>Visit Details</legend>
                        
                        <div class="form-group">
                            <label for="visit_date">Preferred Visit Date*</label>
                            <input type="date" id="visit_date" name="visit_date" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="guest_count">Number of Guests*</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-users"></i>
                                <input type="number" id="guest_count" name="guest_count" value="1" min="1" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="special_requests">Special Requests (Optional)</label>
                            <textarea id="special_requests" name="special_requests" rows="3" placeholder="Any special requirements or questions?"></textarea>
                        </div>
                        
                        <div class="important-notes-box">
                            <p><strong>Important Notes:</strong></p>
                            <ul>
                                <li>All bookings are subject to **approval** by the tourism office.</li>
                                <li>Check your email for the **confirmation** of your appointment.</li>
                                <li>Entry fees will be collected at the attraction site.</li>
                            </ul>
                        </div>
                    </fieldset>

                    <div class="form-actions">
                        <button type="submit" class="submit-button book-visit-button">
                            <i class="fas fa-calendar-plus"></i> Submit Booking Request
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </main>
    
    <?php include 'hotline_data.inc.php'; ?>

</body>
</html>