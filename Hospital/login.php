<?php
session_start();
require_once "includes/db_connect.php";
require_once "includes/functions.php";

/* Initialize message variable */
$msg = "";

/* If already logged in, go to dashboard */
if (isset($_SESSION['role'])) {
    header("Location: ".$_SESSION['role']."/dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $email_db, $hashed_password, $role);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['name'] = $name;
            $_SESSION['role'] = $role;

            header("Location: $role/dashboard.php");
            exit();
        } else {
            $msg = "Incorrect password.";
        }
    } else {
        $msg = "No account found with this email.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Hospital Management System</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(
                rgba(0,0,0,0.55),
                rgba(0,0,0,0.55)
            ),
            url("assets/images/hospital-bg.jpg") no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            background: #ffffff;
            width: 400px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            text-align: center;
        }

        .login-box img {
            width: 70px;
            margin-bottom: 10px;
        }

        .login-box h2 {
            margin-bottom: 20px;
            color: #0077b6;
        }

        .login-box input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .login-box button {
            width: 100%;
            padding: 12px;
            background: #0077b6;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .login-box button:hover {
            background: #023e8a;
        }

        .login-box p {
            margin-top: 15px;
        }

        .login-box a {
            color: #0077b6;
            text-decoration: none;
            font-weight: bold;
        }

        .login-box a:hover {
            text-decoration: underline;
        }

        .error {
            background: #ffe6e6;
            color: #c0392b;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <img src="assets/images/logo.png" alt="Hospital Logo">

    <h2>Hospital Management System</h2>

    <?php if($msg != ""): ?>
        <div class="error"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p>
        Don’t have an account?
        <a href="register.php">Sign up</a>
    </p>

</div>

</body>
</html>

