<?php
include 'admin_auth.php'; // Enforce authentication
include 'db_connect.php'; 

$message = '';

// --- 1. Handle Status Update (Approve/Reject) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && isset($_POST['id'])) {
    $appointment_id = intval($_POST['id']);
    $action = $_POST['action'];
    $new_status = ($action === 'approve') ? 'Approved' : 'Rejected';
    
    // Update the status in the database
    $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $appointment_id);
    
    if ($stmt->execute()) {
        $message = "success|Appointment ID {$appointment_id} has been **{$new_status}**.";
    } else {
        $message = "error|Error updating appointment status: " . $conn->error;
    }
    $stmt->close();
}

// --- 2. Fetch All Appointments (Sorted by Pending, then Date) ---
$appointments = [];
$sql = "SELECT id, booking_id, visitor_name, email, contact_number, attraction_name, guide_name, appointment_date, guest_count, special_requests, status, booked_at 
        FROM appointments 
        ORDER BY FIELD(status, 'Pending', 'Approved', 'Rejected'), appointment_date ASC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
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
    <title>Manage Appointments - Admin</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="admin-body">

    <div class="clean-admin-container">
        <header class="clean-admin-header">
            <div class="header-left">
                <h1>Admin Dashboard</h1>
                <p>San Pablo Tourism Management System</p>
            </div>
            <a href="admin_logout.php" class="clean-logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </header>

        <section class="admin-content-tabs">
            <div class="tab-buttons">
                <a href="admin_dashboard.php" class="tab-button"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="admin_appointments.php" class="tab-button active"><i class="fas fa-calendar-check"></i> Appointments</a>
                <a href="admin_emergencies.php" class="tab-button"><i class="fas fa-exclamation-triangle"></i> Emergency Report</a>
                <a href="admin_attractions.php" class="tab-button"><i class="fas fa-map-marker-alt"></i> Attractions</a>
                <a href="admin_guides.php" class="tab-button"><i class="fas fa-user-tie"></i> Guides</a>
            </div>

            <div class="tab-content-panel">
                <h2>All Booking Requests</h2>
                
                <?php if (!empty($status_message)): ?>
                    <div class="submission-alert admin-alert alert-<?php echo $status_type; ?>">
                        <i class="fas fa-<?php echo ($status_type == 'success' ? 'check-circle' : 'exclamation-circle'); ?>"></i>
                        <?php echo $status_message; ?>
                    </div>
                <?php endif; ?>

                <?php if (count($appointments) > 0): ?>
                <table class="admin-data-table">
                    <thead>
                        <tr>
                            <th>ID/Status</th>
                            <th>Visitor</th>
                            <th>Visit Details</th>
                            <th>Contact</th>
                            <th>Attraction & Guide</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $apt): 
                            // Determine status color class
                            $status_class = strtolower($apt['status']); 
                            if ($status_class === 'pending') $status_class = 'status-pending';
                            if ($status_class === 'approved') $status_class = 'status-approved';
                            if ($status_class === 'rejected') $status_class = 'status-rejected';
                        ?>
                        <tr>
                            <td class="status-cell">
                                <span class="booking-id"><?php echo htmlspecialchars($apt['booking_id']); ?></span>
                                <span class="status-badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($apt['status']); ?></span>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($apt['visitor_name']); ?></strong><br>
                                <small><?php echo htmlspecialchars($apt['email']); ?></small>
                            </td>
                            <td>
                                <i class="fas fa-calendar-day"></i> <?php echo date('M d, Y', strtotime($apt['appointment_date'])); ?><br>
                                <i class="fas fa-users"></i> <?php echo htmlspecialchars($apt['guest_count']); ?> guests
                            </td>
                            <td>
                                <i class="fas fa-phone"></i> <?php echo htmlspecialchars($apt['contact_number']); ?>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($apt['attraction_name']); ?></strong><br>
                                <small class="guide-name-label">Guide: <?php echo $apt['guide_name'] ? htmlspecialchars($apt['guide_name']) : 'None requested'; ?></small>
                            </td>
                            <td class="actions-cell">
                                <?php if ($apt['status'] === 'Pending'): ?>
                                    <form method="POST" style="display:inline-block; margin-right: 5px;">
                                        <input type="hidden" name="id" value="<?php echo $apt['id']; ?>">
                                        <input type="hidden" name="action" value="approve">
                                        <button type="submit" class="action-btn btn-success" title="Approve"><i class="fas fa-check"></i></button>
                                    </form>
                                    <form method="POST" style="display:inline-block;">
                                        <input type="hidden" name="id" value="<?php echo $apt['id']; ?>">
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="action-btn btn-danger" title="Reject"><i class="fas fa-times"></i></button>
                                    </form>
                                <?php else: ?>
                                    <span class="action-btn btn-disabled">Action Taken</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p class="no-data-message">No appointments found.</p>
                <?php endif; ?>
            </div>
        </section>

    </div>

</body>
</html>