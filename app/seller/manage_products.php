<?php
session_start();
require_once __DIR__ . "/../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../../public/login.php");
    exit;
}

$seller_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE seller_id='$seller_id'");

include '../../public/header.php';
?>

<h2>Manage Products</h2>
<a href="add_product.php">+ Add New Product</a>
<table border="1" cellpadding="10">
    <tr><th>ID</th><th>Name</th><th>Price</th><th>Action</th></tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['price']; ?></td>
        <td>
            <a href="edit_product.php?id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="delete_product.php?id=<?php echo $row['id']; ?>">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../../public/footer.php'; ?>
