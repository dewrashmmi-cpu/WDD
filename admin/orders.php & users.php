<!-- admin and orders.php -->
<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle status update.
if(isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];
    $update_sql = "UPDATE orders SET status = '$status' WHERE id = $order_id";
    $conn->query($update_sql);
    header("Location: orders.php");
    exit();
}

$sql = "SELECT o.*, u.username, u.email FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.order_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-container {display: flex; min-height: 100vh;}
        .admin-sidebar {width: 250px; background-color: var(--forest-green); color: white; padding: 2rem 0;}
        .admin-sidebar h2 {padding: 0 1.5rem; margin-bottom: 2rem; color: var(--light-green);}
        .admin-sidebar ul {list-style: none;}
        .admin-sidebar a {display: block; padding: 1rem 1.5rem; color: white; text-decoration: none; transition: background 0.3s;}
        .admin-sidebar a:hover, .admin-sidebar a.active {background-color: rgba(255,255,255,0.1); border-left: 4px solid var(--light-green);}
        .admin-content {flex: 1; padding: 2rem; background-color: #f5f5f5;}
        .orders-table {width: 100%; background: white; border-radius: 10px; overflow: hidden; border-collapse: collapse;}
        .orders-table th {background-color: var(--forest-green); color: white; padding: 1rem; text-align: left;}
        .orders-table td {padding: 1rem; border-bottom: 1px solid #eee;}
        .status-badge {padding: 5px 10px; border-radius: 5px; font-size: 0.9rem; display: inline-block;}
        .status-pending {background-color: #fff3cd; color: #856404;}
        .status-processing {background-color: #cce5ff; color: #004085;}
        .status-shipped {background-color: #d1ecf1; color: #0c5460;}
        .status-delivered {background-color: #d4edda; color: #155724;}
        .status-cancelled {background-color: #f8d7da; color: #721c24;}
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="add-product.php">Add Product</a></li>
                <li><a href="orders.php" class="active">Orders</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="../index.php">View Site</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        
        <div class="admin-content">
            <h1>Manage Orders</h1>
            
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($order = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['username']); ?></td>
                            <td><?php echo htmlspecialchars($order['email']); ?></td>
                            <td><?php echo date('M d, Y H:i', strtotime($order['order_date'])); ?></td>
                            <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td><?php echo $order['payment_method']; ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="" style="display: inline;">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <select name="status" onchange="this.form.submit()" style="padding: 5px; border: 2px solid var(--light-green); border-radius: 5px;">
                                        <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                        <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                        <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                        <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" name="update_status" style="display: none;"></button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>

<!-- admin and users.php -->
<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT * FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-container {display: flex; min-height: 100vh;}
        .admin-sidebar {width: 250px; background-color: var(--forest-green); color: white; padding: 2rem 0;}
        .admin-sidebar h2 {padding: 0 1.5rem; margin-bottom: 2rem; color: var(--light-green);}
        .admin-sidebar ul {list-style: none;}
        .admin-sidebar a {display: block; padding: 1rem 1.5rem; color: white; text-decoration: none; transition: background 0.3s;}
        .admin-sidebar a:hover, .admin-sidebar a.active {background-color: rgba(255,255,255,0.1); border-left: 4px solid var(--light-green);}
        .admin-content {flex: 1; padding: 2rem; background-color: #f5f5f5;}
        .users-table {width: 100%; background: white; border-radius: 10px; overflow: hidden; border-collapse: collapse;}
        .users-table th {background-color: var(--forest-green); color: white; padding: 1rem; text-align: left;}
        .users-table td {padding: 1rem; border-bottom: 1px solid #eee;}
        .user-type-badge {padding: 5px 10px; border-radius: 5px; font-size: 0.9rem;}
        .user-admin {background-color: var(--forest-green); color: white;}
        .user-customer {background-color: var(--light-green); color: var(--black);}
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="add-product.php">Add Product</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="users.php" class="active">Users</a></li>
                <li><a href="../index.php">View Site</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        
        <div class="admin-content">
            <h1>Manage Users</h1>
            
            <table class="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Type</th>
                        <th>Joined</th>
                        <th>Last Login</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone'] ? $user['phone'] : 'N/A'); ?></td>
                            <td>
                                <span class="user-type-badge user-<?php echo $user['user_type']; ?>">
                                    <?php echo ucfirst($user['user_type']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            <td><?php echo $user['last_login'] ? date('M d, Y H:i', strtotime($user['last_login'])) : 'Never'; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>