<?php
include 'db_connect.php';

$message = '';

// --- Handle Form Submission ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_report'])) {
    
    // Sanitize user inputs
    $reporter_name = $conn->real_escape_string($_POST['reporter_name']);
    $contact_number = $conn->real_escape_string($_POST['contact_number']);
    $location = $conn->real_escape_string($_POST['location']);
    $type_of_emergency = $conn->real_escape_string($_POST['type_of_emergency']);
    $description = $conn->real_escape_string($_POST['description']);
    
    if (empty($reporter_name) || empty($contact_number) || empty($location) || empty($type_of_emergency) || empty($description)) {
        $message = "error|Please fill in all required fields.";
    } else {
        // Build the SQL query
        $sql = "INSERT INTO emergency_reports (reporter_name, contact_number, location, type_of_emergency, description, status) 
                VALUES (?, ?, ?, ?, ?, 'New')";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $reporter_name, $contact_number, $location, $type_of_emergency, $description);

        if ($stmt->execute()) {
            $message = "success|Emergency report submitted! Tourism personnel have been notified.";
        } else {
            $message = "error|Error submitting report: " . $conn->error;
        }
        $stmt->close();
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
    <title>Report Emergency - San Pablo Tourism</title>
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
            <li><a href="appointments.php">My Appointments</a></li>
            <li><a href="#" class="emergency-link active"><i class="fas fa-exclamation-triangle"></i> Emergency</a></li>
            <li><a href="admin_login.php">O</a></li> 
            <li><a href="admin_login.php">Admin</a></li>
        </ul>
    </nav>
    
    <main class="report-emergency-page-content">
        
        <div class="report-emergency-container">
            
            <?php if (!empty($status_message)): ?>
                <div class="submission-alert alert-<?php echo $status_type; ?> form-top-alert">
                    <i class="fas fa-<?php echo ($status_type == 'success' ? 'check-circle' : 'exclamation-circle'); ?>"></i>
                    <?php echo htmlspecialchars($status_message); ?>
                </div>
            <?php endif; ?>

            <div class="report-wrapper">
                <header class="report-header">
                    <div class="alert-danger header-alert">
                        <i class="fas fa-exclamation-triangle"></i>
                        Report Emergency
                    </div>
                    <p>Fill out this form to report an emergency situation</p>
                </header>
                
                <div class="important-warning-box">
                    <p><i class="fas fa-triangle-exclamation"></i> **For Immediate Life-Threatening Emergencies:**</p>
                    <p class="small-text">Please call **911** or the appropriate emergency hotline directly. This form is for reporting non-life-threatening situations that require attention.</p>
                </div>

                <form method="POST" action="report_emergency.php" class="emergency-report-form">
                    <input type="hidden" name="submit_report" value="1">
                    
                    <fieldset class="form-section">
                        <legend>Your Information</legend>
                        
                        <div class="form-group">
                            <label for="reporter_name">Your Name*</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-user"></i>
                                <input type="text" id="reporter_name" name="reporter_name" placeholder="Juan Dela Cruz" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="contact_number">Contact Number*</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-phone"></i>
                                <input type="text" id="contact_number" name="contact_number" placeholder="+63 917 123 4567" required>
                            </div>
                        </div>
                    </fieldset>
                    
                    <fieldset class="form-section">
                        <legend>Emergency Details</legend>
                        
                        <div class="form-group">
                            <label for="location">Location*</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-map-marker-alt"></i>
                                <input type="text" id="location" name="location" placeholder="e.g., Lake Sampaloc, Barangay San Lorenzo" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="type_of_emergency">Type of Emergency*</label>
                            <select id="type_of_emergency" name="type_of_emergency" required>
                                <option value="">Select emergency type</option>
                                <option value="Medical (Non-Life Threatening)">Medical (Non-Life Threatening)</option>
                                <option value="Lost Person/Child">Lost Person/Child</option>
                                <option value="Accident/Injury (Minor)">Accident/Injury (Minor)</option>
                                <option value="Suspicious Activity">Suspicious Activity</option>
                                <option value="Lost Property">Lost Property</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description*</label>
                            <textarea id="description" name="description" rows="5" placeholder="Please provide as many details as possible about the emergency..." required></textarea>
                        </div>
                    </fieldset>

                    <div class="form-actions-footer">
                        <button type="submit" class="submit-report-button"><i class="fas fa-flag"></i> Submit Report</button>
                        <a href="javascript:history.back()" class="cancel-btn">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

    </main>
    
    <?php include 'hotline_data.inc.php'; ?>

</body>
</html>