<?php
session_start();
include 'includes/db.php';

// Get featured products.
$sql = "SELECT * FROM products WHERE featured = 1 LIMIT 6";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Velvet Vogue - Premium Fashion Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header -->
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

    <!-- Section -->
    <section class="hero">
        <h1>Welcome to Velvet Vogue</h1>
        <p>VELVET VOGUE ELEGANCE </p>
        <a href="products.php" class="btn btn-green">Shop Now</a>
    </section>

    
    <div class="container">
        <h2>Featured Collection</h2>
        
        <div class="products-grid">
            <?php if($result && $result->num_rows > 0): ?>
                <?php while($product = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="product-image">
                        <div class="product-info">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-price <?php echo $product['sale_price'] ? 'sale' : ''; ?>">
                                $<?php echo $product['sale_price'] ? $product['sale_price'] : $product['price']; ?>
                                <?php if($product['sale_price']): ?>
                                    <span class="old-price">$<?php echo $product['price']; ?></span>
                                <?php endif; ?>
                            </p>
                            <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No featured products available at the moment.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Velvet Vogue . All Rights Reserved.</p>
        <p>Premium Fashion | Velvet Vogue Collection</p>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>

<?php $conn->close(); ?>