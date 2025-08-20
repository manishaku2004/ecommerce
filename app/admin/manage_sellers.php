<?php
session_start();
// require_once("../app/config/config.php");
require_once __DIR__ . "/../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../public/login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM users WHERE role='seller'");
include '../../public/header.php';
?>

<h2>Manage Sellers</h2>
<table border="1" cellpadding="10">
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Action</th></tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><a href="delete_seller.php?id=<?php echo $row['id']; ?>">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../../public/footer.php'; ?>
