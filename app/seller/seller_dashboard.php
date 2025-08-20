<?php
session_start();
require_once __DIR__ . "/../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../../public/login.php");
    exit;
}

include '../../public/header.php';
?>

<h2>Seller Dashboard</h2>
<ul>
    <li><a href="../../app/seller/add_product.php">Add Product</a></li>
    <li><a href="../../app/seller/manage_products.php">Manage Products</a></li>
    <li><a href="../../app/seller/order.php">View Orders</a></li>
    <li><a href="../../app/seller/profile.php">My Profile</a></li>
    
</ul>

<?php include '../../public/footer.php'; ?>
