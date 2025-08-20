<?php
session_start();
include 'header.php';
require_once("../app/config/config.php");

// ✅ Only admin can view users (optional check)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch all users from database
$sql = "SELECT id, name, email, created_at FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<main>
    <h2>Registered Users</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr style="background: #007bff; color: white;">
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Joined At</th>
        </tr>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No users found!</td>
            </tr>
        <?php endif; ?>
    </table>
</main>

<?php include 'footer.php'; ?>
