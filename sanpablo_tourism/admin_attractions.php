<?php
include 'admin_auth.php'; // Enforce authentication
include 'db_connect.php'; 

$message = '';
$action = isset($_GET['action']) ? $_GET['action'] : 'view';
$attraction_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$attraction_data = [];

// --- Database Operations (CUD) ---

// A. Handle DELETE
if ($action === 'delete' && $attraction_id > 0) {
    $stmt = $conn->prepare("DELETE FROM attractions WHERE id = ?");
    $stmt->bind_param("i", $attraction_id);
    if ($stmt->execute()) {
        $message = "success|Attraction ID {$attraction_id} successfully deleted.";
    } else {
        $message = "error|Error deleting attraction: " . $conn->error;
    }
    $stmt->close();
    header("Location: admin_attractions.php?message_status=" . urlencode($message));
    exit();
}

// B. Handle CREATE and UPDATE
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_attraction'])) {
    
    // Sanitize and escape input fields
    $name = $conn->real_escape_string($_POST['name']);
    $category = $conn->real_escape_string($_POST['category']);
    $description = $conn->real_escape_string($_POST['description']);
    $history = $conn->real_escape_string($_POST['history']);
    $location = $conn->real_escape_string($_POST['location']);
    $contact_number = $conn->real_escape_string($_POST['contact_number']);
    $opening_hours = $conn->real_escape_string($_POST['opening_hours']);
    $price = $conn->real_escape_string($_POST['entry_fee']);
    $image_file = '';

if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = 'uploads/attractions/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_tmp = $_FILES['image_file']['tmp_name'];
    $file_name = basename($_FILES['image_file']['name']);
    $target_path = $upload_dir . time() . '_' . $file_name;

    if (move_uploaded_file($file_tmp, $target_path)) {
        $image_file = $target_path;
    } else {
        $message = "error|Image upload failed.";
    }
} else {
    // If editing and no new file is uploaded, keep the existing image
    if (!empty($_POST['attraction_id'])) {
        $image_file = $attraction_data['image_file'] ?? '';
    }
}
 
    $famous_for = $conn->real_escape_string($_POST['famous_for']);
    $apt_id = intval($_POST['attraction_id']);

    if ($apt_id > 0) {
        // UPDATE existing attraction
        $sql = "UPDATE attractions SET name=?, category=?, description=?, history=?, location=?, contact_number=?, opening_hours=?, price=?, image_file=?, famous_for=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssi", $name, $category, $description, $history, $location, $contact_number, $opening_hours, $price, $image_file, $famous_for, $apt_id);
        
        if ($stmt->execute()) {
            $message = "success|Attraction '{$name}' updated successfully!";
        } else {
            $message = "error|Error updating attraction: " . $conn->error;
        }
    } else {
        // CREATE new attraction
        $sql = "INSERT INTO attractions (name, category, description, history, location, contact_number, opening_hours, price, image_file, famous_for) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssss", $name, $category, $description, $history, $location, $contact_number, $opening_hours, $price, $image_file, $famous_for);

        if ($stmt->execute()) {
            $message = "success|New attraction '{$name}' added successfully!";
        } else {
            $message = "error|Error adding attraction: " . $conn->error;
        }
    }
    $stmt->close();
    header("Location: admin_attractions.php?message_status=" . urlencode($message));
    exit();
}


// --- C. Fetch Data for READ and EDIT ---

// Handle URL message parameter
if (isset($_GET['message_status'])) {
    $message = urldecode($_GET['message_status']);
}

// Fetch data for EDIT form if action is 'edit'
if ($action === 'edit' && $attraction_id > 0) {
    $sql = "SELECT * FROM attractions WHERE id = $attraction_id";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $attraction_data = $result->fetch_assoc();
    } else {
        $message = "error|Attraction not found for editing.";
        $action = 'view';
    }
}

// Fetch ALL attractions for the VIEW list
$attractions = [];
if ($action === 'view') {
    $sql = "SELECT * FROM attractions ORDER BY name ASC";
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $attractions[] = $row;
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
    <title>Manage Attractions - Admin</title>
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
                <a href="admin_attractions.php" class="tab-button active"><i class="fas fa-map-marker-alt"></i> Attractions</a>
                <a href="admin_guides.php" class="tab-button"><i class="fas fa-user-tie"></i> Guides</a>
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
                        <a href="admin_attractions.php?action=add" class="add-new-btn"><i class="fas fa-plus"></i> Add New Attraction</a>
                    </div>
                    
                    <?php if (count($attractions) > 0): ?>
                        <div class="attractions-cards-list">
                            <?php foreach ($attractions as $att): 
                                $famous_for_tags = explode(',', $att['famous_for']);
                            ?>
                            <div class="attraction-card">
                                <img src="<?php echo htmlspecialchars($att['image_file']); ?>" alt="<?php echo htmlspecialchars($att['name']); ?>" class="attraction-card-img">
                                <div class="attraction-details">
                                    <div class="attraction-title-row">
                                        <h3><?php echo htmlspecialchars($att['name']); ?></h3>
                                        <span class="attraction-category-badge"><?php echo htmlspecialchars($att['category']); ?></span>
                                    </div>
                                    <p class="attraction-description"><?php echo htmlspecialchars(substr($att['description'], 0, 100)) . '...'; ?></p>
                                    
                                    <div class="attraction-meta">
                                        <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($att['location']); ?></p>
                                        <p><i class="fas fa-clock"></i> <?php echo htmlspecialchars($att['opening_hours']); ?></p>
                                        <p><i class="fas fa-peso-sign"></i> ₱<?php echo htmlspecialchars($att['price']); ?> per person</p>
                                    </div>
                                    
                                    <div class="attraction-tags-container">
                                        <?php foreach ($famous_for_tags as $tag): ?>
                                            <?php if(trim($tag)): ?>
                                            <span class="small-tag"><?php echo htmlspecialchars(trim($tag)); ?></span>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="attraction-actions">
                                    <a href="admin_attractions.php?action=edit&id=<?php echo $att['id']; ?>" class="action-btn btn-edit" title="Edit"><i class="fas fa-pencil-alt"></i></a>
                                    <a href="admin_attractions.php?action=delete&id=<?php echo $att['id']; ?>" onclick="return confirm('Are you sure you want to delete this attraction?');" class="action-btn btn-delete" title="Delete"><i class="fas fa-trash"></i></a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-appointments-box">
                            <i class="fas fa-map-marked-alt"></i>
                            <p>No attractions have been added yet.</p>
                        </div>
                    <?php endif; ?>

                <?php else: // Add/Edit Form ?>
                    <?php 
                        $is_edit = ($action === 'edit');
                        $form_title = $is_edit ? 'Edit Attraction: ' . ($attraction_data['name'] ?? 'N/A') : 'Add New Attraction';
                    ?>
                    
                    <div class="add-edit-attraction-form-wrapper">
                        <h2><?php echo $form_title; ?></h2>
                        <form method="POST" action="admin_attractions.php" class="attraction-form" enctype="multipart/form-data">
                            <input type="hidden" name="attraction_id" value="<?php echo $attraction_data['id'] ?? ''; ?>">
                            <input type="hidden" name="save_attraction" value="1">
                            
                            <div class="form-row">
                                <div class="form-group half-width">
                                    <label for="name">Name *</label>
                                    <input type="text" id="name" name="name" placeholder="e.g., Lake Yambo" value="<?php echo htmlspecialchars($attraction_data['name'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group half-width">
                                    <label for="category">Category *</label>
                                    <select id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        <?php 
                                            // Pre-defined categories
                                            $categories = ['Lake', 'Historical Site', 'Nature Park', 'Cultural'];
                                            $current_cat = $attraction_data['category'] ?? '';
                                            foreach ($categories as $cat) {
                                                $selected = ($cat === $current_cat) ? 'selected' : '';
                                                echo "<option value='{$cat}' {$selected}>{$cat}</option>";
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="description">Description *</label>
                                <textarea id="description" name="description" rows="3" placeholder="Brief description of the attraction" required><?php echo htmlspecialchars($attraction_data['description'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="history">History *</label>
                                <textarea id="history" name="history" rows="4" placeholder="Historical background and significance" required><?php echo htmlspecialchars($attraction_data['history'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group half-width">
                                    <label for="location">Location *</label>
                                    <input type="text" id="location" name="location" placeholder="e.g., Brgy. Sta. Cruz, San Pablo City" value="<?php echo htmlspecialchars($attraction_data['location'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group half-width">
                                    <label for="contact_number">Contact Number</label>
                                    <input type="text" id="contact_number" name="contact_number" placeholder="e.g., (049) 562-1234" value="<?php echo htmlspecialchars($attraction_data['contact_number'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group half-width">
                                    <label for="opening_hours">Opening Hours</label>
                                    <input type="text" id="opening_hours" name="opening_hours" placeholder="e.g., 6:00 AM - 6:00 PM" value="<?php echo htmlspecialchars($attraction_data['opening_hours'] ?? ''); ?>">
                                </div>
                                <div class="form-group half-width">
                                    <label for="entry_fee">Entry Fee</label>
                                    <input type="text" id="entry_fee" name="entry_fee" placeholder="e.g., Free or ₱50 per person" value="<?php echo htmlspecialchars($attraction_data['price'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="form-group full-width">
                            <label for="image_file">Upload Image</label>
                           <input type="file" id="image_file" name="image_file" accept="image/*">
                            <small class="input-hint">Upload an image (JPG, PNG, etc.) from your computer.</small>

                              <?php if (!empty($attraction_data['image_file'])): ?>
                                 <div class="preview-image">
                              <p>Current Image:</p>
                          <img src="<?php echo htmlspecialchars($attraction_data['image_file']); ?>" alt="Current Image" style="max-width: 200px; border-radius: 6px;">
                               </div>
                                        <?php endif; ?>
                                </div>

                            
                            <div class="form-group full-width">
                                <label for="famous_for">Famous For (Comma-separated)</label>
                                <input type="text" id="famous_for" name="famous_for" placeholder="e.g., Boating, Fishing, Scenic views" value="<?php echo htmlspecialchars($attraction_data['famous_for'] ?? ''); ?>">
                                <small class="input-hint">Separate each item with a comma.</small>
                            </div>

                            <div class="form-actions-footer">
                                <button type="submit" class="save-btn"><i class="fas fa-save"></i> Save</button>
                                <a href="admin_attractions.php" class="cancel-btn"><i class="fas fa-times"></i> Cancel</a>
                            </div>
                        </form>
                    </div>

                <?php endif; ?>

            </div>
        </section>
    </div>

</body>
</html>