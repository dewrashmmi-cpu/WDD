<?php
session_start();
include 'includes/db.php';

// Get filter values.
$category = isset($_GET['category']) ? $_GET['category'] : '';
$gender = isset($_GET['gender']) ? $_GET['gender'] : '';
$min_price = isset($_GET['min_price']) ? $_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? $_GET['max_price'] : 10000;
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Build SQL query with filters.
$sql = "SELECT * FROM products WHERE 1=1";

if ($category != '') {
    $sql .= " AND category = '" . $conn->real_escape_string($category) . "'";
}

if ($gender != '') {
    $sql .= " AND gender = '" . $conn->real_escape_string($gender) . "'";
}

if ($search != '') {
    $sql .= " AND (name LIKE '%" . $conn->real_escape_string($search) . "%' 
              OR description LIKE '%" . $conn->real_escape_string($search) . "%')";
}

$sql .= " AND price BETWEEN $min_price AND $max_price";
$sql .= " ORDER BY created_at DESC";

$result = $conn->query($sql);

// Get all of categories for filter.
$categories_sql = "SELECT DISTINCT category FROM products ORDER BY category";
$categories_result = $conn->query($categories_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - VelvetVogue Web</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body> 
    <header>
        <div class="header-container">
            <a href="index.php" class="logo">Velvet Vogue</a>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="cart.php">Cart 
                        <?php if(isset($_SESSION['cart_count']) && $_SESSION['cart_count'] > 0): ?>
                            <span class="cart-badge"><?php echo $_SESSION['cart_count']; ?></span>
                        <?php endif; ?>
                    </a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="profile.php">Profile</a></li>
                        <li><a href="logout.php">Logout</a></li>
                        <?php if($_SESSION['user_type'] == 'admin'): ?>
                            <li><a href="admin/">Admin</a></li>
                        <?php endif; ?>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <h1>Our Products</h1>

        
        <div class="filters">
            <form method="GET" action="products.php">
                <div class="filter-group">
                    <label>Search:</label>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Search products...">
                </div>

                <div class="filter-group">
                    <label>Category:</label>
                    <select name="category">
                        <option value="">All Categories</option>
                        <?php while($cat = $categories_result->fetch_assoc()): ?>
                            <option value="<?php echo $cat['category']; ?>" 
                                    <?php echo ($category == $cat['category']) ? 'selected' : ''; ?>>
                                <?php echo $cat['category']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Gender:</label>
                    <select name="gender">
                        <option value="">All</option>
                        <option value="Men" <?php echo ($gender == 'Men') ? 'selected' : ''; ?>>Men</option>
                        <option value="Women" <?php echo ($gender == 'Women') ? 'selected' : ''; ?>>Women</option>
                        <option value="Unisex" <?php echo ($gender == 'Unisex') ? 'selected' : ''; ?>>Unisex</option>
                        <option value="Kids" <?php echo ($gender == 'Kids') ? 'selected' : ''; ?>>Kids</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Min Price:</label>
                    <input type="number" name="min_price" value="<?php echo $min_price; ?>" min="0">
                </div>

                <div class="filter-group">
                    <label>Max Price:</label>
                    <input type="number" name="max_price" value="<?php echo $max_price; ?>" min="0">
                </div>

                <button type="submit" class="btn btn-green">Apply Filters</button>
                <a href="products.php" class="btn">Clear Filters</a>
            </form>
        </div>

        
        <div class="products-grid">
            <?php if($result && $result->num_rows > 0): ?>
                <?php while($product = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="product-image">
                        <div class="product-info">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p style="color: #666; font-size: 0.9rem;">
                                <?php echo htmlspecialchars($product['category']); ?> - 
                                <?php echo htmlspecialchars($product['gender']); ?>
                            </p>
                            <p class="product-price <?php echo $product['sale_price'] ? 'sale' : ''; ?>">
                                $<?php echo $product['sale_price'] ? $product['sale_price'] : $product['price']; ?>
                                <?php if($product['sale_price']): ?>
                                    <span class="old-price">$<?php echo $product['price']; ?></span>
                                <?php endif; ?>
                            </p>
                            <?php if($product['stock_quantity'] > 0): ?>
                                <p style="color: #2d5016; font-size: 0.9rem;">In Stock: <?php echo $product['stock_quantity']; ?></p>
                            <?php else: ?>
                                <p style="color: red; font-size: 0.9rem;">Out of Stock</p>
                            <?php endif; ?>
                            <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No products found matching your criteria.</p>
            <?php endif; ?>
        </div>
    </div>

    
    <footer>
        <p>&copy; 2026 Velvet Vogue. All Rights Reserved.</p>
        <p>Premium Fashion | Forest Green Collection</p>
    </footer>
</body>
</html>

<?php $conn->close(); ?>