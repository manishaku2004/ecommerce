<?php
session_start();
require_once __DIR__ . "/../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../../public/login.php");
    exit;
}

$id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$id'");

include '../../public/header.php';
?>

<h2>My Cart</h2>
<table border="1" cellpadding="10">
    <tr><th>Product</th><th>Quantity</th><th>Action</th></tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo $row['product_name']; ?></td>
        <td><?php echo $row['quantity']; ?></td>
        <td><a href="remove_cart.php?id=<?php echo $row['id']; ?>">Remove</a></td>
    </tr>
    <?php endwhile; ?>
</table>

<a href="checkout.php">Proceed to Checkout</a>

<?php include '../../public/footer.php'; ?>
