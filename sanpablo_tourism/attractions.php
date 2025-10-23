<?php
include 'db_connect.php';

$search_query = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$filter_category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : 'All Attractions';

// Build WHERE clause based on filters
$where_clauses = [];
if (!empty($search_query)) {
    $where_clauses[] = "(name LIKE '%{$search_query}%' OR description LIKE '%{$search_query}%')";
}
if ($filter_category !== 'All Attractions' && !empty($filter_category)) {
    $where_clauses[] = "category = '{$filter_category}'";
}

$where_sql = !empty($where_clauses) ? 'WHERE ' . implode(' AND ', $where_clauses) : '';

// Fetch all attractions
$attractions = [];
$sql = "SELECT id, name, description, image_file, location, price, opening_hours, category FROM attractions {$where_sql} ORDER BY name ASC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $attractions[] = $row;
    }
}

// Fetch all unique categories for filters
$categories = [];
$sql_cat = "SELECT DISTINCT category FROM attractions WHERE category IS NOT NULL";
$result_cat = $conn->query($sql_cat);
if ($result_cat) {
    while ($row_cat = $result_cat->fetch_assoc()) {
        $categories[] = $row_cat['category'];
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourist Attractions - San Pablo Tourism</title>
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
            <li><a href="admin_login.php">Admin</a></li>
        </ul>
    </nav>
    
    <main class="attractions-page-content">
        <header class="page-header">
            <h1>Tourist Attractions</h1>
            <p>Explore all the wonderful destinations San Pablo City has to offer</p>
        </header>

        <div class="search-filter-container">
            <form method="GET" action="attractions.php" class="search-form">
                <input type="text" name="search" placeholder="Search attractions..." value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
            <div class="category-filters">
                <a href="attractions.php?search=<?php echo urlencode($search_query); ?>&category=All Attractions" class="filter-tag <?php echo ($filter_category === 'All Attractions' ? 'active' : ''); ?>">All Attractions</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="attractions.php?search=<?php echo urlencode($search_query); ?>&category=<?php echo urlencode($cat); ?>" class="filter-tag <?php echo ($filter_category === $cat ? 'active' : ''); ?>"><?php echo htmlspecialchars($cat); ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="attractions-grid">
            <?php if (!empty($attractions)): ?>
                <?php foreach ($attractions as $attraction): ?>
                    <div class="attraction-card-grid-item">
                        <img src="<?php echo htmlspecialchars($attraction['image_file']); ?>" alt="<?php echo htmlspecialchars($attraction['name']); ?>">
                        <span class="attraction-tag"><?php echo htmlspecialchars($attraction['category']); ?></span>
                        <div class="card-content">
                            <h3><?php echo htmlspecialchars($attraction['name']); ?></h3>
                            <p class="card-location"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($attraction['location']); ?></p>
                            <p class="card-time"><i class="fas fa-clock"></i> <?php echo htmlspecialchars($attraction['opening_hours']); ?></p>
                            <p class="card-price"><i class="fas fa-peso-sign"></i> ₱<?php echo htmlspecialchars($attraction['price']); ?> per person</p>
                            <a href="attraction_details.php?id=<?php echo $attraction['id']; ?>" class="details-button">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-data-message full-width">
                    <p>No attractions found matching your criteria.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'hotline_data.inc.php'; ?>

</body>
</html>