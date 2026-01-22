<?php
session_start();
include 'includes/db.php';

$error = '';
$success = '';

if(isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = $_POST['full_name'];
    
    
    if($password != $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if username exists.
        $check_sql = "SELECT * FROM users WHERE username = '" . $conn->real_escape_string($username) . "'";
        $check_result = $conn->query($check_sql);
        
        if($check_result->num_rows > 0) {
            $error = "Username already exists!";
        } else {
            // Check if email exists.
            $email_check = "SELECT * FROM users WHERE email = '" . $conn->real_escape_string($email) . "'";
            $email_result = $conn->query($email_check);
            
            if($email_result->num_rows > 0) {
                $error = "Email already registered!";
            } else {
                //password.
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert new users. 
                $insert_sql = "INSERT INTO users (username, email, password, full_name, user_type) 
                               VALUES ('" . $conn->real_escape_string($username) . "', 
                                       '" . $conn->real_escape_string($email) . "', 
                                       '$hashed_password', 
                                       '" . $conn->real_escape_string($full_name) . "', 
                                       'customer')";
                
                if($conn->query($insert_sql)) {
                    $success = "Registration successful! You can now login.";
                } else {
                    $error = "Registration failed. Please try again.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - VelvetVogue Web</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .register-container {
            max-width: 500px;
            margin: 3rem auto;
            padding: 2rem;
            background-color: var(--light-bg);
            border-radius: 10px;
            border: 2px solid var(--light-green);
        }
        
        .register-container h1 {
            text-align: center;
            color: var(--forest-green);
            margin-bottom: 2rem;
        }
        
        .error-message {
            background-color: #ffcccc;
            color: #cc0000;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .success-message {
            background-color: #ccffcc;
            color: #006600;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .login-link {
            text-align: center;
            margin-top: 1rem;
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
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="register-container">
            <h1>Create Account</h1>
            
            <?php if($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="success-message">
                    <?php echo $success; ?>
                    <br><a href="login.php" style="color: var(--forest-green);">Click here to login</a>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Full Name:</label>
                    <input type="text" name="full_name" required>
                </div>
                
                <div class="form-group">
                    <label>Username:</label>
                    <input type="text" name="username" required>
                </div>
                
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label>Confirm Password:</label>
                    <input type="password" name="confirm_password" required minlength="6">
                </div>
                
                <button type="submit" name="register" class="btn btn-green" 
                        style="width: 100%; padding: 12px;">Register</button>
            </form>
            
            <div class="login-link">
                <p>Already have an account? <a href="login.php" style="color: var(--forest-green);">Login here</a></p>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Velvet Vogue. All Rights Reserved.</p>
    </footer>
</body>
</html>

<?php $conn->close(); ?>