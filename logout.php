<!--logout.php -->
<?php
session_start();
session_destroy();
header("Location: index.php");
exit();
?>

<!-- order-success.php -->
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
        <p>&copy; 2026 Velvet Vogue. All Rights Reserved.</p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>

<!-- profile.php -->
<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user infomations.
$user_sql = "SELECT * FROM users WHERE id = $user_id";
$user_result = $conn->query($user_sql);
$user = $user_result->fetch_assoc();

// Get orders.
$orders_sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC";
$orders_result = $conn->query($orders_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - VelvetVogue Web</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .profile-container {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
            margin: 2rem 0;
        }
        .profile-card {
            background-color: var(--light-bg);
            padding: 2rem;
            border-radius: 10px;
            height: fit-content;
        }
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }
        .orders-table th {
            background-color: var(--forest-green);
            color: white;
            padding: 1rem;
            text-align: left;
        }
        .orders-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--light-bg);
        }
        @media (max-width: 768px) {
            .profile-container {
                grid-template-columns: 1fr;
            }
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
        <h1>My Profile</h1>
        
        <div class="profile-container">
            <div class="profile-card">
                <h2 style="color: var(--forest-green); margin-bottom: 1rem;">Account Details</h2>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Account Type:</strong> <?php echo ucfirst($user['user_type']); ?></p>
                <p><strong>Member Since:</strong> <?php echo date('M d, Y', strtotime($user['created_at'])); ?></p>
            </div>
            
            <div>
                <h2 style="margin-bottom: 1rem;">My Orders</h2>
                
                <?php if($orders_result && $orders_result->num_rows > 0): ?>
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($order = $orders_result->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                    <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td><?php echo $order['payment_method']; ?></td>
                                    <td>
                                        <span style="padding: 5px 10px; background: var(--light-green); border-radius: 5px;">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; padding: 2rem; background: var(--light-bg); border-radius: 10px;">
                        No orders yet. <a href="products.php" style="color: var(--forest-green);">Start shopping!</a>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 VelvetVogue Web. All Rights Reserved.</p>
    </footer>
</body>
</html>
<?php $conn->close(); ?>