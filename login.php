<?php
session_start();
include 'includes/db.php';

// If already logged in redirect.
if(isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$error = '';

if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
   
    if(empty($email) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        // Checking user.
        $sql = "SELECT * FROM users WHERE email = '" . $conn->real_escape_string($email) . "'";
        $result = $conn->query($sql);
        
        if($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verifing password.
            if(password_verify($password, $user['password'])) {
                //  successful log.
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_type'] = $user['user_type'];
                $_SESSION['full_name'] = $user['full_name'];
                
                // update last login.
                $update_sql = "UPDATE users SET last_login = NOW() WHERE id = " . $user['id'];
                $conn->query($update_sql);
                
                // get cart count.
                $cart_sql = "SELECT SUM(quantity) as total FROM cart WHERE user_id = " . $user['id'];
                $cart_result = $conn->query($cart_sql);
                $cart_row = $cart_result->fetch_assoc();
                $_SESSION['cart_count'] = $cart_row['total'] ? $cart_row['total'] : 0;
                

                //redirect based on user type.
                if($user['user_type'] == 'admin') {
                    header('Location: admin/index.php');
                } else {
                    header('Location: index.php');
                }
                exit();
            } else {
                $error = "Invalid email or password";
            }
        } else {
            $error = "Invalid email or password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - VelvetVogue Web</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .login-container {
            max-width: 400px;
            margin: 3rem auto;
            padding: 2rem;
            background: var(--light-bg);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .login-container h2 {
            text-align: center;
            color: var(--forest-green);
            margin-bottom: 2rem;
        }
        .error-message {
            background: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 1rem;
            text-align: center;
        }
        .success-message {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 1rem;
            text-align: center;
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
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="login-container">
            <h2>Login to Velvet Vogue</h2>
            
            <?php if($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['success'])): ?>
                <div class="success-message"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required placeholder="Enter your email">
                </div>

                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required placeholder="Enter your password">
                </div>

                <button type="submit" name="login" class="btn btn-green" style="width: 100%;">
                    Login
                </button>
            </form>

            <p style="text-align: center; margin-top: 1rem;">
                Don't have an account? <a href="register.php" style="color: var(--forest-green);">Register here</a>
            </p>

            <p style="text-align: center; margin-top: 1rem; font-size: 0.9rem; color: #666;">
                <strong>Admin Login:</strong><br>
                Email: admin@velvetvogue.com<br>
                Password: admin123
            </p>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Velvet Vogue. All Rights Reserved.</p>
    </footer>
</body>
</html>

<?php $conn->close(); ?>