
<?php
session_start();
include 'config.php';

$error_message = "";
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (
        empty($name) ||
        empty($email) ||
        empty($mobile) ||
        empty($password) ||
        empty($confirm_password)
    ) {

        $error_message = "Please fill all fields.";

    } elseif ($password !== $confirm_password) {

        $error_message = "Passwords do not match.";

    } else {

        // Check email already exists
        $check_stmt = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param(
            $check_stmt,
            "s",
            $email
        );

        mysqli_stmt_execute($check_stmt);

        $result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($result) > 0) {

            $error_message = "Email already registered.";

        } else {

            // Secure password hash
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert user
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO users
                (name, email, mobile, password)
                VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $name,
                $email,
                $mobile,
                $hashed_password
            );

            if (mysqli_stmt_execute($stmt)) {

                header("Location: login.php");
                exit();

            } else {

                $error_message =
                    "Registration failed.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Register - Smart Kirana</title>

    <link rel="stylesheet "href="register.css">
</head>
<body>

<div class="container">

    <div class="register-card">

        <h2 class="brand-title">
            Smart Kirana
        </h2>

        <p class="subtitle">
            Create your account
        </p>

        <?php if (!empty($error_message)): ?>
            <div class="error-box">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Name</label>
                <input
                    type="text"
                    name="name"
                    placeholder="Enter your name"
                    required
                >
            </div>

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    placeholder="Enter email"
                    required
                >
            </div>

            <div class="form-group">
                <label>Mobile</label>
                <input
                    type="text"
                    name="mobile"
                    placeholder="Enter mobile number"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Enter password"
                    required
                >
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input
                    type="password"
                    name="confirm_password"
                    placeholder="Confirm password"
                    required
                >
            </div>

            <button
                type="submit"
                class="btn-register"
            >
                Register
            </button>

        </form>

        <p class="footer-text">
            Already have an account?
            <a href="login.php">
                Login
            </a>
        </p>

    </div>

</div>

</body>
</html>

