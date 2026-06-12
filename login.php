<?php
session_start();

include 'config.php';

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {

        $error_message =
        "Please fill all fields.";

    } else {

        $sql =
        "SELECT * FROM users
        WHERE email = '$email'";

        $result =
        mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {

            $user =
            mysqli_fetch_assoc($result);

            if (
                password_verify(
                    $password,
                    $user['password']
                )
            ) {

                $_SESSION['user_id']
                    = $user['id'];

                $_SESSION['user_name']
                    = $user['name'];

                $_SESSION['logged_in']
                    = true;

                header(
                    "Location: check_subscription.php"
                );
                exit();

            } else {

                $error_message =
                "Wrong password";
            }

        } else {

            $error_message =
            "Email not found";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Kirana - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
    
</head>
<body>

<div class="container">
    <div class="login-card">
        <h2 class="brand-title">Smart Kirana</h2>
        <p class="subtitle">Sign in to manage your grocery store</p>

        <?php if (!empty($error_message)): ?>
            <div class="error-box">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" 
                placeholder="enter your email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-login">Log In</button>
        </form>

        <p class="footer-text">
            New here? <a href="register.php">Create an account</a>
        </p>
    </div>
</div>

</body>
</html>