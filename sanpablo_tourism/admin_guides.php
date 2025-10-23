<?php
include 'admin_auth.php'; // Enforce authentication
include 'db_connect.php'; 

// --- Placeholder for Guide Management Logic ---
$message = '';
$action = isset($_GET['action']) ? $_GET['action'] : 'view';
$guide_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$guide_data = [];

// A. Handle DELETE (similar to attractions)
if ($action === 'delete' && $guide_id > 0) {
    $stmt = $conn->prepare("DELETE FROM guides WHERE id = ?");
    $stmt->bind_param("i", $guide_id);
    if ($stmt->execute()) {
        $message = "success|Guide ID {$guide_id} successfully deleted.";
    } else {
        $message = "error|Error deleting guide: " . $conn->error;
    }
    $stmt->close();
    header("Location: admin_guides.php?message_status=" . urlencode($message));
    exit();
}

// B. Handle CREATE and UPDATE (similar to attractions, using guide-specific fields)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_guide'])) {
    
    // Sanitize and escape input fields
    $name = $conn->real_escape_string($_POST['name']);
    $experience = $conn->real_escape_string($_POST['experience']);
    $rating = floatval($_POST['rating']);
    $languages = $conn->real_escape_string($_POST['languages']);
    $specializations = $conn->real_escape_string($_POST['specializations']);
    $contact_number = $conn->real_escape_string($_POST['contact_number']);
    $image_file = $conn->real_escape_string($_POST['image_url']); 
    $status = $conn->real_escape_string($_POST['status']);
    $g_id = intval($_POST['guide_id']);

    if ($g_id > 0) {
        // UPDATE existing guide
        $sql = "UPDATE guides SET name=?, experience=?, rating=?, languages=?, specializations=?, contact_number=?, image_file=?, status=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssisssssi", $name, $experience, $rating, $languages, $specializations, $contact_number, $image_file, $status, $g_id);
        
        if ($stmt->execute()) {
            $message = "success|Guide '{$name}' updated successfully!";
        } else {
            $message = "error|Error updating guide: " . $conn->error;
        }
    } else {
        // CREATE new guide
        $sql = "INSERT INTO guides (name, experience, rating, languages, specializations, contact_number, image_file, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssissss", $name, $experience, $rating, $languages, $specializations, $contact_number, $image_file, $status);

        if ($stmt->execute()) {
            $message = "success|New guide '{$name}' added successfully!";
        } else {
            $message = "error|Error adding guide: " . $conn->error;
        }
    }
    $stmt->close();
    header("Location: admin_guides.php?message_status=" . urlencode($message));
    exit();
}

// C. Fetch Data for READ and EDIT
if (isset($_GET['message_status'])) {
    $message = urldecode($_GET['message_status']);
}

if ($action === 'edit' && $guide_id > 0) {
    $sql = "SELECT * FROM guides WHERE id = $guide_id";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $guide_data = $result->fetch_assoc();
    } else {
        $message = "error|Guide not found for editing.";
        $action = 'view';
    }
}

// Fetch ALL guides for the VIEW list
$guides = [];
if ($action === 'view') {
    $sql = "SELECT * FROM guides ORDER BY status DESC, name ASC";
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $guides[] = $row;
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
    <title>Manage Guides - Admin</title>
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
                <a href="admin_emergencies.php" class="tab-button"><i class="fas fa-exclamation-triangle"></i> Emergency Report</a>
                <a href="admin_attractions.php" class="tab-button"><i class="fas fa-map-marker-alt"></i> Attractions</a>
                <a href="admin_guides.php" class="tab-button active"><i class="fas fa-user-tie"></i> Guides</a>
            </div>

            <div class="tab-content-panel">
                
                <?php if (!empty($status_message)): ?>
                    <div class="submission-alert admin-alert alert-<?php echo $status_type; ?>">
                        <i class="fas fa-<?php echo ($status_type == 'success' ? 'check-circle' : 'exclamation-circle'); ?>"></i>
                        <?php echo $status_message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($action === 'view'): ?>
                    <div class="attractions-list-header">
                        <h2>Manage Tourist Guides</h2>
                        <a href="admin_guides.php?action=add" class="add-new-btn"><i class="fas fa-user-plus"></i> Add New Guide</a>
                    </div>
                    
                    <?php if (count($guides) > 0): ?>
                        <div class="guides-cards-list-admin">
                            <?php foreach ($guides as $guide): ?>
                            <div class="guide-admin-card">
                                <img src="<?php echo htmlspecialchars($guide['image_file']); ?>" alt="<?php echo htmlspecialchars($guide['name']); ?>" class="guide-admin-img">
                                <div class="guide-admin-details">
                                    <div class="guide-admin-header-row">
                                        <h3><?php echo htmlspecialchars($guide['name']); ?></h3>
                                        <span class="guide-status-badge status-<?php echo strtolower($guide['status']); ?>"><?php echo htmlspecialchars($guide['status']); ?></span>
                                    </div>
                                    <p class="guide-meta-info">
                                        <i class="fas fa-star"></i> <?php echo htmlspecialchars($guide['rating']); ?> • 
                                        <i class="fas fa-briefcase"></i> <?php echo htmlspecialchars($guide['experience']); ?>
                                    </p>
                                    <p><i class="fas fa-globe"></i> <?php echo htmlspecialchars($guide['languages']); ?></p>
                                    <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($guide['contact_number']); ?></p>
                                    
                                    <h4 class="specialization-heading">Specializations:</h4>
                                    <div class="specialization-tags">
                                        <?php $specs = explode(',', $guide['specializations']);
                                        foreach ($specs as $spec): ?>
                                            <span class="small-tag"><?php echo htmlspecialchars(trim($spec)); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="guide-admin-actions">
                                    <a href="admin_guides.php?action=edit&id=<?php echo $guide['id']; ?>" class="action-btn btn-edit" title="Edit"><i class="fas fa-pencil-alt"></i></a>
                                    <a href="admin_guides.php?action=delete&id=<?php echo $guide['id']; ?>" onclick="return confirm('Are you sure you want to delete this guide?');" class="action-btn btn-delete" title="Delete"><i class="fas fa-trash"></i></a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-appointments-box">
                            <i class="fas fa-user-slash"></i>
                            <p>No guides have been added yet.</p>
                        </div>
                    <?php endif; ?>

                <?php else: // Add/Edit Guide Form ?>
                    <?php 
                        $is_edit = ($action === 'edit');
                        $form_title = $is_edit ? 'Edit Guide: ' . ($guide_data['name'] ?? 'N/A') : 'Add New Guide';
                    ?>
                    
                    <div class="add-edit-attraction-form-wrapper">
                        <h2><?php echo $form_title; ?></h2>
                        <form method="POST" action="admin_guides.php" class="attraction-form">
                            <input type="hidden" name="guide_id" value="<?php echo $guide_data['id'] ?? ''; ?>">
                            <input type="hidden" name="save_guide" value="1">
                            
                            <div class="form-row">
                                <div class="form-group half-width">
                                    <label for="name">Full Name *</label>
                                    <input type="text" id="name" name="name" placeholder="e.g., Carlos Mendoza" value="<?php echo htmlspecialchars($guide_data['name'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group half-width">
                                    <label for="status">Verification Status *</label>
                                    <select id="status" name="status" required>
                                        <option value="Verified" <?php echo (($guide_data['status'] ?? '') === 'Verified' ? 'selected' : ''); ?>>Verified</option>
                                        <option value="Pending" <?php echo (($guide_data['status'] ?? '') === 'Pending' ? 'selected' : ''); ?>>Pending</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group third-width">
                                    <label for="experience">Experience *</label>
                                    <input type="text" id="experience" name="experience" placeholder="e.g., 8 years experience" value="<?php echo htmlspecialchars($guide_data['experience'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group third-width">
                                    <label for="rating">Rating (0.0 - 5.0) *</label>
                                    <input type="number" step="0.1" min="0" max="5" id="rating" name="rating" placeholder="e.g., 4.8" value="<?php echo htmlspecialchars($guide_data['rating'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group third-width">
                                    <label for="contact_number">Contact Number *</label>
                                    <input type="text" id="contact_number" name="contact_number" placeholder="e.g., +63 917 123 4567" value="<?php echo htmlspecialchars($guide_data['contact_number'] ?? ''); ?>" required>
                                </div>
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="languages">Languages (Comma-separated) *</label>
                                <input type="text" id="languages" name="languages" placeholder="e.g., English, Filipino, Spanish" value="<?php echo htmlspecialchars($guide_data['languages'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="specializations">Specializations (Comma-separated) *</label>
                                <input type="text" id="specializations" name="specializations" placeholder="e.g., Nature Tours, Historical Sites" value="<?php echo htmlspecialchars($guide_data['specializations'] ?? ''); ?>" required>
                            </div>

                            <div class="form-group full-width">
                                <label for="image_url">Image URL</label>
                                <input type="url" id="image_url" name="image_url" placeholder="https://example.com/guide_photo.jpg" value="<?php echo htmlspecialchars($guide_data['image_file'] ?? ''); ?>">
                                <small class="input-hint">Enter the URL of the guide's profile photo.</small>
                            </div>

                            <div class="form-actions-footer">
                                <button type="submit" class="save-btn"><i class="fas fa-save"></i> Save</button>
                                <a href="admin_guides.php" class="cancel-btn"><i class="fas fa-times"></i> Cancel</a>
                            </div>
                        </form>
                    </div>

                <?php endif; ?>

            </div>
        </section>
    </div>

</body>
</html>