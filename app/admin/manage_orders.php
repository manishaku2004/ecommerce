<?php
session_start();
// require_once("../app/config/config.php");
require_once __DIR__ . "/../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../public/login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM orders");
include '../../public/header.php';
?>

<h2>Manage Orders</h2>
<table border="1" cellpadding="10">
    <tr><th>Order ID</th><th>User</th><th>Product</th><th>Status</th></tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['user_id']; ?></td>
        <td><?php echo $row['product_id']; ?></td>
        <td><?php echo $row['status']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../../public/footer.php'; ?>
