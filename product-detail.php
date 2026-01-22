<?php
session_start();
include 'includes/db.php';

// Get product ID.
if(!isset($_GET['id'])) {
    header('Location: products.php');
    exit();
}

$product_id = intval($_GET['id']);

// Get product details.
$sql = "SELECT * FROM products WHERE id = $product_id";
$result = $conn->query($sql);

if($result->num_rows == 0) {
    header('Location: products.php');
    exit();
}

$product = $result->fetch_assoc();

//Add to Cart.
if(isset($_POST['add_to_cart'])) {
    if(!isset($_SESSION['user_id'])) {
        $_SESSION['error'] = "Please login to add items to cart";
        header('Location: login.php');
        exit();
    }
    
    $user_id = $_SESSION['user_id'];
    $quantity = intval($_POST['quantity']);
    $size = isset($_POST['size']) ? $_POST['size'] : '';
    $color = isset($_POST['color']) ? $_POST['color'] : '';
    
   
    $check_sql = "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id";
    $check_result = $conn->query($check_sql);
    
    if($check_result->num_rows > 0) {
        
        $update_sql = "UPDATE cart SET quantity = quantity + $quantity WHERE user_id = $user_id AND product_id = $product_id";
        $conn->query($update_sql);
    } else {
        
        $insert_sql = "INSERT INTO cart (user_id, product_id, quantity, size, color) 
                       VALUES ($user_id, $product_id, $quantity, '$size', '$color')";
        $conn->query($insert_sql);
    }
    
    // Update cart count.
    $count_sql = "SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id";
    $count_result = $conn->query($count_sql);
    $count_row = $count_result->fetch_assoc();
    $_SESSION['cart_count'] = $count_row['total'];
    
    $_SESSION['success'] = "Product added to cart!";
    header('Location: cart.php');
    exit();
}

// Get available sizes and colors.
$sizes = explode(',', $product['size']);
$colors = explode(',', $product['color']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - VelvetVogue Web</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-top: 2rem;
        }
        .product-detail img {
            width: 100%;
            border-radius: 10px;
        }
        .detail-info h1 {
            color: var(--forest-green);
            margin-bottom: 1rem;
        }
        .price-section {
            margin: 1.5rem 0;
        }
        .current-price {
            font-size: 2rem;
            color: var(--forest-green);
            font-weight: bold;
        }
        .original-price {
            text-decoration: line-through;
            color: #999;
            margin-left: 1rem;
        }
        .product-meta {
            background: var(--light-bg);
            padding: 1rem;
            border-radius: 5px;
            margin: 1rem 0;
        }
        @media (max-width: 768px) {
            .product-detail {
                grid-template-columns: 1fr;
            }
        }
    </style>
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
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="product-detail">
            <div class="product-image-section">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>

            <div class="detail-info">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="price-section">
                    <span class="current-price">
                        $<?php echo $product['sale_price'] ? $product['sale_price'] : $product['price']; ?>
                    </span>
                    <?php if($product['sale_price']): ?>
                        <span class="original-price">$<?php echo $product['price']; ?></span>
                    <?php endif; ?>
                </div>

                <div class="product-meta">
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?></p>
                    <p><strong>Gender:</strong> <?php echo htmlspecialchars($product['gender']); ?></p>
                    <p><strong>Material:</strong> <?php echo htmlspecialchars($product['material']); ?></p>
                    <p><strong>Stock:</strong> 
                        <?php if($product['stock_quantity'] > 0): ?>
                            <span style="color: green;"><?php echo $product['stock_quantity']; ?> available</span>
                        <?php else: ?>
                            <span style="color: red;">Out of Stock</span>
                        <?php endif; ?>
                    </p>
                </div>

                <div class="description">
                    <h3>Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>

                <?php if($product['stock_quantity'] > 0): ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Size:</label>
                        <select name="size" required>
                            <option value="">Select Size</option>
                            <?php foreach($sizes as $size): ?>
                                <option value="<?php echo trim($size); ?>"><?php echo trim($size); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Color:</label>
                        <select name="color" required>
                            <option value="">Select Color</option>
                            <?php foreach($colors as $color): ?>
                                <option value="<?php echo trim($color); ?>"><?php echo trim($color); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Quantity:</label>
                        <input type="number" name="quantity" value="1" min="1" 
                               max="<?php echo $product['stock_quantity']; ?>" required>
                    </div>

                    <button type="submit" name="add_to_cart" class="btn btn-green" style="width: 100%;">
                        Add to Cart
                    </button>
                </form>
                <?php else: ?>
                    <p style="color: red; font-weight: bold;">This product is currently out of stock.</p>
                <?php endif; ?>

                <a href="products.php" class="btn" style="display: inline-block; margin-top: 1rem;">
                    ← Back to Products
                </a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Velvet Vogue. All Rights Reserved.</p>
    </footer>
</body>
</html>

<?php $conn->close(); ?>