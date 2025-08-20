<?php
session_start();
require_once __DIR__ . "/../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../../public/login.php");
    exit;
}

$id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($result);

include '../../public/header.php';
?>

<h2>My Profile</h2>
<form method="post" action="">
    Name: <input type="text" name="name" value="<?php echo $user['name']; ?>"><br><br>
    Email: <input type="email" name="email" value="<?php echo $user['email']; ?>"><br><br>
    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id='$id'");
    echo "<p style='color:green;'>Profile updated successfully!</p>";
}
?>

<?php include '../../public/footer.php'; ?>
