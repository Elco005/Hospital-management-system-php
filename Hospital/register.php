<?php
session_start();
require_once "includes/db_connect.php";
require_once "includes/functions.php";

/* Redirect if already logged in */
if (isset($_SESSION['role'])) {
    header("Location: ".$_SESSION['role']."/dashboard.php");
    exit();
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = cleanInput($_POST['name']);
    $email    = cleanInput($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Allowed roles ONLY (no admin here)
    $allowed_roles = ['patient', 'doctor'];
    $role = in_array($_POST['role'], $allowed_roles) ? $_POST['role'] : 'patient';

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $msg = "Email already exists.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $name, $email, $password, $role);

        if ($stmt->execute()) {
            $msg = "Registration successful! You can now log in.";
        } else {
            $msg = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Hospital Management System</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background:
                linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
                url("assets/images/hospital-bg.jpg") no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .register-box {
            background: #ffffff;
            width: 420px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 20px 45px rgba(0,0,0,0.35);
            text-align: center;
        }

        .register-box img {
            width: 70px;
            margin-bottom: 10px;
        }

        .register-box h2 {
            margin-bottom: 20px;
            color: #0077b6;
        }

        .register-box input,
        .register-box select {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        .register-box button {
            width: 100%;
            padding: 12px;
            background: #0077b6;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .register-box button:hover {
            background: #023e8a;
        }

        .register-box p {
            margin-top: 15px;
        }

        .register-box a {
            color: #0077b6;
            text-decoration: none;
            font-weight: bold;
        }

        .register-box a:hover {
            text-decoration: underline;
        }

        .error {
            background: #ffe6e6;
            color: #c0392b;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .success {
            background: #e6ffee;
            color: #2ecc71;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="register-box">

    <img src="assets/images/logo.png" alt="Hospital Logo">

    <h2>Create Account</h2>

    <?php if($msg != ""): ?>
        <div class="<?php echo (str_contains($msg, 'successful')) ? 'success' : 'error'; ?>">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email Address" required>

        <input type="password" name="password" placeholder="Password" required>

        <select name="role" required>
            <option value="">Select Role</option>
            <option value="patient">Patient</option>
            <option value="doctor">Doctor</option>
        </select>

        <button type="submit">Register</button>
    </form>

    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>


