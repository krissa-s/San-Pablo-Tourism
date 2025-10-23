<?php
include 'admin_auth.php'; // Enforce authentication
include 'db_connect.php'; 

// --- Fetch Dashboard Metrics ---

// 1. Total Attractions
$sql_attractions = "SELECT COUNT(*) AS total_attractions FROM attractions";
$res_attractions = $conn->query($sql_attractions);
$attractions_count = $res_attractions->fetch_assoc()['total_attractions'] ?? 0;

// 2. Total Pending Appointments
$sql_pending = "SELECT COUNT(*) AS total_pending FROM appointments WHERE status = 'Pending'";
$res_pending = $conn->query($sql_pending);
$pending_count = $res_pending->fetch_assoc()['total_pending'] ?? 0;

// 3. Total Appointments
$sql_total_apt = "SELECT COUNT(*) AS total_appointments FROM appointments";
$res_total_apt = $conn->query($sql_total_apt);
$total_appointments_count = $res_total_apt->fetch_assoc()['total_appointments'] ?? 0;

// 4. Total Pending Emergency Reports
$sql_emergency = "SELECT COUNT(*) AS total_pending FROM emergency_reports WHERE status = 'New'";
$res_emergency = $conn->query($sql_emergency);
$emergency_count = $res_emergency->fetch_assoc()['total_pending'] ?? 0;


// --- Fetch Recent Appointments for the Dashboard View ---
$recent_appointments = [];
$sql_recent = "SELECT visitor_name, attraction_name, appointment_date, status 
               FROM appointments 
               ORDER BY booked_at DESC 
               LIMIT 5";
$res_recent = $conn->query($sql_recent);
if ($res_recent) {
    while ($row = $res_recent->fetch_assoc()) {
        $recent_appointments[] = $row;
    }
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - San Pablo Tourism</title>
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

        <section class="clean-metrics-grid">
            
            <div class="clean-metric-card color-purple">
                <p class="metric-label">Total Attractions</p>
                <h2 class="metric-value"><?php echo $attractions_count; ?></h2>
                <div class="icon-indicator"><i class="fas fa-map-marker-alt"></i></div>
            </div>

            <div class="clean-metric-card color-yellow">
                <p class="metric-label">Pending Appointments</p>
                <h2 class="metric-value"><?php echo $pending_count; ?></h2>
                <div class="icon-indicator"><i class="fas fa-clock"></i></div>
            </div>

            <div class="clean-metric-card color-blue">
                <p class="metric-label">Total Appointments</p>
                <h2 class="metric-value"><?php echo $total_appointments_count; ?></h2>
                <div class="icon-indicator"><i class="fas fa-calendar-alt"></i></div>
            </div>
            
            <div class="clean-metric-card color-red">
                <p class="metric-label">Pending Emergencies</p>
                <h2 class="metric-value"><?php echo $emergency_count; ?></h2>
                <div class="icon-indicator"><i class="fas fa-exclamation-triangle"></i></div>
            </div>

        </section>

        <section class="admin-content-tabs">
            <div class="tab-buttons">
                <a href="admin_dashboard.php" class="tab-button active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="admin_appointments.php" class="tab-button"><i class="fas fa-calendar-check"></i> Appointments</a>
                <a href="admin_emergencies.php" class="tab-button"><i class="fas fa-exclamation-triangle"></i> Emergency Report</a>
                <a href="admin_attractions.php" class="tab-button"><i class="fas fa-map-marker-alt"></i> Attractions</a>
                <a href="admin_guides.php" class="tab-button"><i class="fas fa-user-tie"></i> Guides</a>
            </div>

            <div class="tab-content-panel">
                <h2>Recent Booking Requests</h2>
                <?php if (!empty($recent_appointments)): ?>
                    <table class="admin-data-table recent-activity-table">
                        <thead>
                            <tr>
                                <th>Visitor Name</th>
                                <th>Attraction</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_appointments as $apt): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($apt['visitor_name']); ?></td>
                                <td><?php echo htmlspecialchars($apt['attraction_name']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($apt['appointment_date'])); ?></td>
                                <td><span class="status-badge status-<?php echo strtolower($apt['status']); ?>"><?php echo htmlspecialchars($apt['status']); ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-appointments-box">
                        <i class="fas fa-calendar-times"></i>
                        <p>No recent activity yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

    </div>

</body>
</html>