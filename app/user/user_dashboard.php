<?php
session_start();
require_once __DIR__ . "/../config/config.php";

// If not logged in as user, redirect
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../../public/login.php");
    exit;
}

include '../../public/header.php';
?>

<h2>Welcome, <?php echo $_SESSION['name']; ?>!</h2>
<p>This is your user dashboard.</p>

<ul>
    <li><a href="../../app/user/user_profile.php">My Profile</a></li>
    <li><a href="../../app/user/user_orders.php">My Orders</a></li>
    <li><a href="../../app/user/cart.php">My Cart</a></li>
    <li><a href="../../app/user/wishlist.php">My Wishlist</a></li>
</ul>

<?php include '../../public/footer.php'; ?>
