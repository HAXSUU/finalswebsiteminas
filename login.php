<?php

session_start();
include("config.php");

// Run login logic only when the form is submitted
if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Use a prepared statement to prevent SQL injection
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        // Check if the entered password matches the stored hashed password
        if (password_verify($password, $user['password_hash'])) {

            // Save username in session and redirect to dashboard
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();

        } else {
            $error = "Incorrect password. Please try again.";
        }

    } else {
        $error = "No account found with that username.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Westlife Login</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-card {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            width: 350px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .input-field {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: #0d1b2a;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            margin-top: 5px;
        }

        .login-btn:hover {
            opacity: 0.9;
        }

        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .register-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #0d1b2a;
            font-size: 14px;
        }

        .register-link:hover {
            text-decoration: underline;
        }

    </style>

</head>
<body>

<div class="login-card">

    <h2>Login</h2>

    <!-- Show error message if login failed -->
    <?php if (isset($error)): ?>
        <p class="error-message"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <input
            class="input-field"
            type="text"
            name="username"
            placeholder="Username"
            required>

        <input
            class="input-field"
            type="password"
            name="password"
            placeholder="Password"
            required>

        <button class="login-btn" type="submit" name="login">
            Login
        </button>

    </form>

    <a class="register-link" href="register.php">
        Don't have an account? Create one
    </a>

</div>

</body>
</html>