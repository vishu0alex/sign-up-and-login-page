<?php
session_start();
if (isset($_SESSION['user_id'])) { header("Location: profile.php"); exit; }
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Home</title>
<style>
/* General body */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f0f2f5;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

/* Container */
.container {
    background-color: #fff;
    padding: 40px 30px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    text-align: center;
    width: 100%;
    max-width: 400px;
}

/* Top image (placeholder) */
.container img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 50%;
    margin-bottom: 20px;
    background-color: #ccc; /* blank photo placeholder */
}

/* Heading */
.container h2 {
    margin-bottom: 20px;
    color: #333;
}

/* Links */
.container a {
    display: inline-block;
    margin: 10px 15px;
    padding: 10px 20px;
    background-color: #6B73FF;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.container a:hover {
    background-color: #4e55d3;
}

/* Responsive */
@media (max-width: 480px) {
    .container {
        padding: 30px 20px;
    }
    .container a {
        width: 100%;
        margin: 10px 0;
    }
}
</style>
</head>
<body>

<div class="container">
    <img src="uploads/istockphoto-522855255-612x612.jpg" alt="Placeholder Image">
    <h2>Welcome to Social Network</h2>
    <a href="signup.php">Sign Up</a>
    <a href="login.php">Login</a>
</div>

</body>
</html>
