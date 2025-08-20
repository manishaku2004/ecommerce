<?php
// Include database config if needed
// require_once("../app/config/config.php");
require_once __DIR__ . "/../app/config/config.php";


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My E-commerce</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <!-- Header -->
    <header>
        <h1>My E-commerce Website</h1>
      <nav>
    <a href="
        <?php 
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
            echo '../admin/dashboard.php';
        } elseif (isset($_SESSION['role']) && $_SESSION['role'] == 'seller') {
            echo '../seller/seller_dashboard.php';
        } else {
            echo 'user/user_dashboard.php';
        }
        ?>
    ">Home</a> |
    
    <a href="manage_products.php">Products</a> |
    <a href="cart.php">Cart</a> |

    <?php if(isset($_SESSION['user_name'])): ?>
        Welcome, <?php echo $_SESSION['user_name']; ?> |
        <a href="../../public/logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a> |
        <a href="signup.php">Signup</a>
    <?php endif; ?>
</nav>


    </header>
    <hr>
