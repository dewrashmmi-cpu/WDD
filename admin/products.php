<!-- admin and products.php -->
<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle delete.
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete_sql = "DELETE FROM products WHERE id = $id";
    $conn->query($delete_sql);
    header("Location: products.php");
    exit();
}

// Get all products.
$sql = "SELECT * FROM products ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-container {display: flex; min-height: 100vh;}
        .admin-sidebar {width: 250px; background-color: var(--forest-green); color: white; padding: 2rem 0;}
        .admin-sidebar h2 {padding: 0 1.5rem; margin-bottom: 2rem; color: var(--light-green);}
        .admin-sidebar ul {list-style: none;}
        .admin-sidebar a {display: block; padding: 1rem 1.5rem; color: white; text-decoration: none; transition: background 0.3s;}
        .admin-sidebar a:hover, .admin-sidebar a.active {background-color: rgba(255,255,255,0.1); border-left: 4px solid var(--light-green);}
        .admin-content {flex: 1; padding: 2rem; background-color: #f5f5f5;}
        .products-table {width: 100%; background: white; border-radius: 10px; overflow: hidden; border-collapse: collapse;}
        .products-table th {background-color: var(--forest-green); color: white; padding: 1rem; text-align: left;}
        .products-table td {padding: 1rem; border-bottom: 1px solid #eee;}
        .product-thumb {width: 60px; height: 60px; object-fit: cover; border-radius: 5px;}
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="products.php" class="active">Products</a></li>
                <li><a href="add-product.php">Add Product</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="../index.php">View Site</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        
        <div class="admin-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1>Manage Products</h1>
                <a href="add-product.php" class="btn btn-green">Add New Product</a>
            </div>
            
            <table class="products-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($product = $result->fetch_assoc()): ?>
                        <tr>
                            <td><img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="product-thumb"></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['category']); ?></td>
                            <td>$<?php echo $product['sale_price'] ? $product['sale_price'] : $product['price']; ?></td>
                            <td><?php echo $product['stock_quantity']; ?></td>
                            <td>
                                <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn" style="font-size: 0.9rem; padding: 5px 10px;">Edit</a>
                                <a href="products.php?delete=<?php echo $product['id']; ?>" onclick="return confirm('Delete this product?')" style="color: #cc0000; margin-left: 10px;">Delete</a>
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

<!-- admin and add-product.php -->
<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$success = '';
$error = '';

if(isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $sale_price = $_POST['sale_price'] ? $_POST['sale_price'] : NULL;
    $category = $_POST['category'];
    $subcategory = $_POST['subcategory'];
    $gender = $_POST['gender'];
    $size = $_POST['size'];
    $color = $_POST['color'];
    $material = $_POST['material'];
    $stock = $_POST['stock_quantity'];
    $image_url = $_POST['image_url'];
    $featured = isset($_POST['featured']) ? 1 : 0;
    $new_arrival = isset($_POST['new_arrival']) ? 1 : 0;
    
    $sql = "INSERT INTO products (name, description, price, sale_price, image_url, category, subcategory, gender, size, color, material, stock_quantity, featured, new_arrival) 
            VALUES ('" . $conn->real_escape_string($name) . "', 
                    '" . $conn->real_escape_string($description) . "', 
                    $price, " . ($sale_price ? $sale_price : 'NULL') . ", 
                    '" . $conn->real_escape_string($image_url) . "', 
                    '" . $conn->real_escape_string($category) . "', 
                    '" . $conn->real_escape_string($subcategory) . "', 
                    '$gender', 
                    '" . $conn->real_escape_string($size) . "', 
                    '" . $conn->real_escape_string($color) . "', 
                    '" . $conn->real_escape_string($material) . "', 
                    $stock, $featured, $new_arrival)";
    
    if($conn->query($sql)) {
        $success = "Product added successfully!";
    } else {
        $error = "Failed to add product.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-container {display: flex; min-height: 100vh;}
        .admin-sidebar {width: 250px; background-color: var(--forest-green); color: white; padding: 2rem 0;}
        .admin-sidebar h2 {padding: 0 1.5rem; margin-bottom: 2rem; color: var(--light-green);}
        .admin-sidebar ul {list-style: none;}
        .admin-sidebar a {display: block; padding: 1rem 1.5rem; color: white; text-decoration: none; transition: background 0.3s;}
        .admin-sidebar a:hover, .admin-sidebar a.active {background-color: rgba(255,255,255,0.1); border-left: 4px solid var(--light-green);}
        .admin-content {flex: 1; padding: 2rem; background-color: #f5f5f5;}
        .form-container {max-width: 800px; background: white; padding: 2rem; border-radius: 10px;}
        .success-message {background-color: #ccffcc; color: #006600; padding: 10px; border-radius: 5px; margin-bottom: 1rem;}
        .error-message {background-color: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 1rem;}
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="add-product.php" class="active">Add Product</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="../index.php">View Site</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
        
        <div class="admin-content">
            <h1>Add New Product</h1>
            
            <div class="form-container">
                <?php if($success): ?>
                    <div class="success-message"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="error-message"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Product Name:</label>
                        <input type="text" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Description:</label>
                        <textarea name="description" rows="4" required></textarea>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>Price:</label>
                            <input type="number" name="price" step="0.01" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Sale Price (optional):</label>
                            <input type="number" name="sale_price" step="0.01">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Image URL:</label>
                        <input type="url" name="image_url" required placeholder="https://example.com/image.jpg">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>Category:</label>
                            <input type="text" name="category" required placeholder="e.g., Dresses, Shirts">
                        </div>
                        
                        <div class="form-group">
                            <label>Subcategory:</label>
                            <input type="text" name="subcategory" required placeholder="e.g., Evening, Casual">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Gender:</label>
                        <select name="gender" required>
                            <option value="Men">Men</option>
                            <option value="Women">Women</option>
                            <option value="Unisex">Unisex</option>
                            <option value="Kids">Kids</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Available Sizes (comma-separated):</label>
                        <input type="text" name="size" required placeholder="XS,S,M,L,XL">
                    </div>
                    
                    <div class="form-group">
                        <label>Available Colors (comma-separated):</label>
                        <input type="text" name="color" required placeholder="Black,Green,White">
                    </div>
                    
                    <div class="form-group">
                        <label>Material:</label>
                        <input type="text" name="material" required placeholder="e.g., Cotton, Silk">
                    </div>
                    
                    <div class="form-group">
                        <label>Stock Quantity:</label>
                        <input type="number" name="stock_quantity" required>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="featured"> Featured Product
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="new_arrival"> New Arrival
                        </label>
                    </div>
                    
                    <button type="submit" name="add_product" class="btn btn-green" style="width: 100%; padding: 15px;">Add Product</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>