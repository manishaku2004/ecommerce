<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../public/login.php");
    exit;
}
include '../..//public/header.php';
?>

<h2>Welcome, Admin <?php echo $_SESSION['user_name']; ?></h2>
<ul>
    <li><a href="../../app/admin/manage_users.php">Manage Users</a></li>
    <li><a href="../../app/admin/manage_sellers.php">Manage Sellers</a></li>
    <li><a href="../../app/admin/manage_products.php">Manage Products</a></li>
    <li><a href="../../app/admin/manage_orders.php">Manage Orders</a></li>
</ul>

<?php include '../../public/footer.php'; ?>
