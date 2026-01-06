<?php
session_start();
if (isset($_SESSION['role'])) {
    header("Location: ".$_SESSION['role']."/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Management System</title>

    <style>
        *{
            box-sizing:border-box;
            margin:0;
            padding:0;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body{
            background-image: url("../images/hospital-bg.jpg") center/cover no-repeat;
            min-height:100vh;
        }

        .overlay{
            background:rgba(0,0,0,0.6);
            min-height:100vh;
            padding:40px 60px;
            color:#fff;
        }

        /* HEADER */
        header{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        header h2{
            font-weight:600;
            letter-spacing:1px;
        }

        .nav-btns a{
            margin-left:15px;
            padding:10px 22px;
            border-radius:25px;
            text-decoration:none;
            font-size:14px;
            transition:0.3s;
            border:1px solid #00c6ff;
            color:#fff;
        }

        .nav-btns a:hover{
            background:#00c6ff;
            color:#000;
        }

        .signup{
            background:#00c6ff;
            color:#000 !important;
        }

        /* HERO SECTION */
        .hero{
            max-width:650px;
            margin-top:120px;
        }

        .hero h1{
            font-size:48px;
            line-height:1.2;
            margin-bottom:20px;
        }

        .hero p{
            font-size:18px;
            opacity:0.9;
        }

        /* BLOG SECTION */
        .blog-section{
            margin-top:100px;
        }

        .blog-section h2{
            margin-bottom:20px;
            font-size:32px;
        }

        .blogs{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:25px;
        }

        .blog-card{
            background:rgba(255,255,255,0.95);
            color:#000;
            padding:25px;
            border-radius:12px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
            transition:0.3s;
        }

        .blog-card:hover{
            transform:translateY(-5px);
        }

        .blog-card h3{
            color:#0077b6;
            margin-bottom:10px;
        }

        .blog-card p{
            font-size:15px;
            line-height:1.6;
        }

        /* FOOTER */
        footer{
            margin-top:80px;
            text-align:center;
            opacity:0.8;
            font-size:14px;
        }
    </style>
</head>
<link rel="stylesheet" href="assets/css/style.css">
<body>

<div class="overlay">

    <header>
        <h2>🏥 CityCare Hospital</h2>
        <div class="nav-btns">
            <a href="login.php">Login</a>
            <a href="register.php" class="signup">Sign Up</a>
        </div>
    </header>

    <section class="hero">
        <h1>Quality Healthcare<br> You Can Trust</h1>
        <p>
            Manage appointments, access medical records, and receive professional
            healthcare services — all in one secure system.
        </p>
    </section>

    <section class="blog-section">
        <h2>Health Blog</h2>

        <div class="blogs">
            <div class="blog-card">
                <h3>Why Regular Checkups Matter</h3>
                <p>
                    Early diagnosis and preventive care help save lives and reduce
                    long-term medical costs.
                </p>
            </div>

            <div class="blog-card">
                <h3>Healthy Living Tips</h3>
                <p>
                    Balanced nutrition, adequate sleep, and daily exercise
                    contribute to long-lasting health.
                </p>
            </div>

            <div class="blog-card">
                <h3>Mental Health Awareness</h3>
                <p>
                    Taking care of your mental health is just as important
                    as physical well-being.
                </p>
            </div>
        </div>
    </section>

    <footer>
        &copy; <?php echo date("Y"); ?> CityCare Hospital. All rights reserved.
    </footer>

</div>

</body>
</html>
