<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get cart items.
$cart_sql = "SELECT c.*, p.name, p.price, p.sale_price 
             FROM cart c 
             JOIN products p ON c.product_id = p.id 
             WHERE c.user_id = $user_id";
$cart_result = $conn->query($cart_sql);

if($cart_result->num_rows == 0) {
    header("Location: cart.php");
    exit();
}

// Calculate total.
$total = 0;
$cart_items = [];
while($item = $cart_result->fetch_assoc()) {
    $price = $item['sale_price'] ? $item['sale_price'] : $item['price'];
    $total += $price * $item['quantity'];
    $cart_items[] = $item;
}

// Handle order placement.
if(isset($_POST['place_order'])) {
    $shipping_address = $_POST['address'] . ', ' . $_POST['city'] . ', ' . $_POST['postal_code'];
    $payment_method = $_POST['payment_method'];
    
    // Insert order.
    $order_sql = "INSERT INTO orders (user_id, total_amount, payment_method, shipping_address) 
                  VALUES ($user_id, " . ($total + 10) . ", '$payment_method', '" . $conn->real_escape_string($shipping_address) . "')";
    
    if($conn->query($order_sql)) {
        $order_id = $conn->insert_id;
        
        // Insert order items.
        foreach($cart_items as $item) {
            $price = $item['sale_price'] ? $item['sale_price'] : $item['price'];
            $item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price, size, color) 
                         VALUES ($order_id, {$item['product_id']}, {$item['quantity']}, $price, 
                                '{$item['size']}', '{$item['color']}')";
            $conn->query($item_sql);
        }
        
        // Clear cart.
        $clear_sql = "DELETE FROM cart WHERE user_id = $user_id";
        $conn->query($clear_sql);
        
        $_SESSION['cart_count'] = 0;
        
        header("Location: order-success.php?order_id=$order_id");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Velvet Vogue</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .checkout-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin: 2rem 0;
        }
        
        .checkout-form {
            background-color: var(--light-bg);
            padding: 2rem;
            border-radius: 10px;
        }
        
        .order-summary {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            border: 2px solid var(--light-green);
            height: fit-content;
        }
        
        @media (max-width: 768px) {
            .checkout-container {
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
                    <li><a href="cart.php">Cart</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <h1>Checkout</h1>
        
        <div class="checkout-container">
            <div class="checkout-form">
                <h2>Shipping Information</h2>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Full Address:</label>
                        <textarea name="address" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>City:</label>
                        <input type="text" name="city" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Postal Code:</label>
                        <input type="text" name="postal_code" required>
                    </div>
                    
                    <h2 style="margin-top: 2rem;">Payment Method</h2>
                    
                    <div class="form-group">
                        <label>
                            <input type="radio" name="payment_method" value="Credit Card" checked>
                            Credit Card
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="radio" name="payment_method" value="PayPal">
                            PayPal
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="radio" name="payment_method" value="Cash on Delivery">
                            Cash on Delivery
                        </label>
                    </div>
                    
                    <button type="submit" name="place_order" class="btn btn-green" 
                            style="width: 100%; padding: 15px; font-size: 1.1rem; margin-top: 1rem;">
                        Place Order
                    </button>
                </form>
            </div>
            
            <div class="order-summary">
                <h2>Order Summary</h2>
                
                <?php foreach($cart_items as $item): 
                    $price = $item['sale_price'] ? $item['sale_price'] : $item['price'];
                ?>
                    <div style="margin: 1rem 0; padding-bottom: 0.5rem; border-bottom: 1px solid var(--light-bg);">
                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                        <br>Qty: <?php echo $item['quantity']; ?> × $<?php echo number_format($price, 2); ?>
                        = $<?php echo number_format($price * $item['quantity'], 2); ?>
                    </div>
                <?php endforeach; ?>
                
                <div style="margin-top: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; margin: 0.5rem 0;">
                        <span>Subtotal:</span>
                        <strong>$<?php echo number_format($total, 2); ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin: 0.5rem 0;">
                        <span>Shipping:</span>
                        <strong>$10.00</strong>
                    </div>
                    <hr style="margin: 1rem 0;">
                    <div style="display: flex; justify-content: space-between; font-size: 1.3rem;">
                        <span><strong>Total:</strong></span>
                        <strong style="color: var(--forest-green);">$<?php echo number_format($total + 10, 2); ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Velvet Vogue. All Rights Reserved.</p>
    </footer>
</body>
</html>

<?php $conn->close(); ?>