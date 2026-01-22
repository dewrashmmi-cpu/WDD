<?php
session_start();
include 'includes/db.php';

// Check if user is logged in.
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

//remove from cart.
if(isset($_GET['remove'])) {
    $cart_id = intval($_GET['remove']);
    $delete_sql = "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id";
    $conn->query($delete_sql);
    header("Location: cart.php");
    exit();
}

// Handle updaaate quantityy.
if(isset($_POST['update_cart'])) {
    foreach($_POST['quantity'] as $cart_id => $quantity) {
        $quantity = intval($quantity);
        if($quantity > 0) {
            $update_sql = "UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $user_id";
            $conn->query($update_sql);
        }
    }
    header("Location: cart.php");
    exit();
}

// Get cart itemss.
$sql = "SELECT c.*, p.name, p.price, p.sale_price, p.image_url, p.stock_quantity 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = $user_id";
$result = $conn->query($sql);

// Calculate total.
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - VelvetVogue Web</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin: 2rem 0;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .cart-table th {
            background-color: var(--forest-green);
            color: white;
            padding: 1rem;
            text-align: left;
        }
        
        .cart-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--light-bg);
        }
        
        .cart-item-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .cart-summary {
            background-color: var(--light-bg);
            padding: 2rem;
            border-radius: 10px;
            margin-top: 2rem;
            max-width: 400px;
            margin-left: auto;
        }
        
        .quantity-input {
            width: 60px;
            padding: 5px;
            border: 2px solid var(--light-green);
            border-radius: 5px;
        }
        
        .empty-cart {
            text-align: center;
            padding: 3rem;
            background-color: var(--light-bg);
            border-radius: 10px;
            margin: 2rem 0;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <a href="index.php" class="logo">VelvetVogue Web</a>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="cart.php">Cart</a></li>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <h1>Shopping Cart</h1>
        
        <?php if($result && $result->num_rows > 0): ?>
            <form method="POST" action="">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Details</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($item = $result->fetch_assoc()): 
                            $price = $item['sale_price'] ? $item['sale_price'] : $item['price'];
                            $subtotal = $price * $item['quantity'];
                            $total += $subtotal;
                        ?>
                            <tr>
                                <td>
                                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                         class="cart-item-image">
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
                                    Size: <?php echo htmlspecialchars($item['size']); ?><br>
                                    Color: <?php echo htmlspecialchars($item['color']); ?>
                                </td>
                                <td>$<?php echo number_format($price, 2); ?></td>
                                <td>
                                    <input type="number" name="quantity[<?php echo $item['id']; ?>]" 
                                           value="<?php echo $item['quantity']; ?>" 
                                           min="1" max="<?php echo $item['stock_quantity']; ?>" 
                                           class="quantity-input">
                                </td>
                                <td><strong>$<?php echo number_format($subtotal, 2); ?></strong></td>
                                <td>
                                    <a href="cart.php?remove=<?php echo $item['id']; ?>" 
                                       onclick="return confirm('Remove this item?')"
                                       style="color: #cc0000;">Remove</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <div style="text-align: right; margin-bottom: 1rem;">
                    <button type="submit" name="update_cart" class="btn">Update Cart</button>
                </div>
            </form>
            
            <div class="cart-summary">
                <h2>Order Summary</h2>
                <div style="display: flex; justify-content: space-between; margin: 1rem 0;">
                    <span>Subtotal:</span>
                    <strong>$<?php echo number_format($total, 2); ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; margin: 1rem 0;">
                    <span>Shipping:</span>
                    <strong>$10.00</strong>
                </div>
                <hr style="margin: 1rem 0;">
                <div style="display: flex; justify-content: space-between; margin: 1rem 0; font-size: 1.3rem;">
                    <span><strong>Total:</strong></span>
                    <strong style="color: var(--forest-green);">$<?php echo number_format($total + 10, 2); ?></strong>
                </div>
                
                <a href="checkout.php" class="btn btn-green" style="width: 100%; text-align: center; display: block; margin-top: 1rem;">
                    Proceed to Checkout
                </a>
            </div>
            
        <?php else: ?>
            <div class="empty-cart">
                <h2>Your cart is empty</h2>
                <p>Add some amazing products to get started!</p>
                <a href="products.php" class="btn btn-green" style="margin-top: 1rem;">Shop Now</a>
            </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2025 VelvetVogue Web. All Rights Reserved.</p>
    </footer>
</body>
</html>

<?php 
// Update cart counts.
$count_sql = "SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id";
$count_result = $conn->query($count_sql);
$count_row = $count_result->fetch_assoc();
$_SESSION['cart_count'] = $count_row['total'] ? $count_row['total'] : 0;

$conn->close(); 
?>