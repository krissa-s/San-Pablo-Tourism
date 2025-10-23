<?php
include 'admin_auth.php'; // Enforce authentication
include 'db_connect.php'; 

// --- Placeholder for Emergency Management Logic ---
$message = '';

// Handle Status Update (e.g., Mark as Resolved)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'resolve') {
    $report_id = intval($_POST['id']);
    $stmt = $conn->prepare("UPDATE emergency_reports SET status = 'Resolved' WHERE id = ?");
    $stmt->bind_param("i", $report_id);
    if ($stmt->execute()) {
        $message = "success|Emergency Report ID {$report_id} marked as **Resolved**.";
    } else {
        $message = "error|Error updating report status: " . $conn->error;
    }
    $stmt->close();
}

// Fetch all reports (New first)
$reports = [];
$sql = "SELECT * FROM emergency_reports 
        ORDER BY FIELD(status, 'New', 'Investigating', 'Resolved'), reported_at DESC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $reports[] = $row;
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
    <title>Manage Emergencies - Admin</title>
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
                <a href="admin_appointments.php" class="tab-button"><i class="fas fa-calendar-check"></i> Appointments</a>
                <a href="admin_emergencies.php" class="tab-button active"><i class="fas fa-exclamation-triangle"></i> Emergency Report</a>
                <a href="admin_attractions.php" class="tab-button"><i class="fas fa-map-marker-alt"></i> Attractions</a>
                <a href="admin_guides.php" class="tab-button"><i class="fas fa-user-tie"></i> Guides</a>
            </div>

            <div class="tab-content-panel">
                <h2>Emergency Reports</h2>
                
                <?php if (!empty($status_message)): ?>
                    <div class="submission-alert admin-alert alert-<?php echo $status_type; ?>">
                        <i class="fas fa-<?php echo ($status_type == 'success' ? 'check-circle' : 'exclamation-circle'); ?>"></i>
                        <?php echo $status_message; ?>
                    </div>
                <?php endif; ?>

                <?php if (count($reports) > 0): ?>
                <table class="admin-data-table emergency-table">
                    <thead>
                        <tr>
                            <th>ID/Status</th>
                            <th>Reporter</th>
                            <th>Emergency Type</th>
                            <th>Location</th>
                            <th>Description</th>
                            <th>Reported At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $report): 
                            $status_class = strtolower($report['status']); 
                        ?>
                        <tr class="<?php echo ($report['status'] === 'New' ? 'new-report-row' : ''); ?>">
                            <td class="status-cell">
                                <span class="booking-id">#<?php echo htmlspecialchars($report['id']); ?></span>
                                <span class="status-badge status-<?php echo $status_class; ?>"><?php echo htmlspecialchars($report['status']); ?></span>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($report['reporter_name']); ?></strong><br>
                                <small><?php echo htmlspecialchars($report['contact_number']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($report['type_of_emergency']); ?></td>
                            <td><?php echo htmlspecialchars($report['location']); ?></td>
                            <td class="description-cell">
                                <p><?php echo htmlspecialchars(substr($report['description'], 0, 80)) . '...'; ?></p>
                            </td>
                            <td><?php echo date('M d, Y h:i A', strtotime($report['reported_at'])); ?></td>
                            <td class="actions-cell">
                                <?php if ($report['status'] === 'New' || $report['status'] === 'Investigating'): ?>
                                    <form method="POST" style="display:inline-block;">
                                        <input type="hidden" name="id" value="<?php echo $report['id']; ?>">
                                        <input type="hidden" name="action" value="resolve">
                                        <button type="submit" class="action-btn btn-resolve" title="Mark as Resolved" onclick="return confirm('Are you sure you want to mark this report as Resolved?');"><i class="fas fa-check"></i> Resolve</button>
                                    </form>
                                <?php else: ?>
                                    <span class="action-btn btn-disabled">Resolved</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="no-appointments-box">
                        <i class="fas fa-bell-slash"></i>
                        <p>No emergency reports have been submitted.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

    </div>

</body>
</html> 