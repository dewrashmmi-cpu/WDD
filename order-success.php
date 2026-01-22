<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$result = $conn->query($sql);
$order = $result->fetch_assoc();

if(!$order) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - VelvetVogue Web</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .success-container {
            max-width: 600px;
            margin: 3rem auto;
            padding: 3rem;
            background: linear-gradient(135deg, var(--light-green) 0%, white 100%);
            border-radius: 10px;
            text-align: center;
            border: 3px solid var(--forest-green);
        }
        .checkmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: var(--forest-green);
            color: white;
            font-size: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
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
                    <li><a href="profile.php">My Orders</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="success-container">
            <div class="checkmark">✓</div>
            <h1 style="color: var(--forest-green);">Order Placed Successfully!</h1>
            <p style="font-size: 1.1rem; margin: 1rem 0;">Thank you for your purchase!</p>
            
            <div style="background: white; padding: 1.5rem; border-radius: 5px; margin: 2rem 0;">
                <p><strong>Order ID:</strong> #<?php echo $order_id; ?></p>
                <p><strong>Total Amount:</strong> $<?php echo number_format($order['total_amount'], 2); ?></p>
                <p><strong>Payment Method:</strong> <?php echo $order['payment_method']; ?></p>
                <p><strong>Status:</strong> <span style="color: var(--forest-green);">Pending</span></p>
            </div>
            
            <a href="products.php" class="btn btn-green">Continue Shopping</a>
            <a href="profile.php" class="btn" style="margin-left: 1rem;">View Orders</a>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Velvet Voge. All Rights Reserved.</p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>