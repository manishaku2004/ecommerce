<?php
session_start();
require_once __DIR__ . "/../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../../public/login.php");
    exit;
}

$seller_id = $_SESSION['user_id'];
$sql = "SELECT o.id, o.user_id, o.product_id, p.name, o.quantity, o.status 
        FROM orders o
        JOIN products p ON o.product_id = p.id
        WHERE p.seller_id = '$seller_id'";
$result = mysqli_query($conn, $sql);

include '../../public/header.php';
?>

<h2>Orders</h2>
<table border="1" cellpadding="10">
    <tr><th>Order ID</th><th>Product</th><th>Qty</th><th>Status</th></tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['quantity']; ?></td>
        <td><?php echo $row['status']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../../public/footer.php'; ?>
