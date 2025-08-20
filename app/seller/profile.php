<?php
session_start();
require_once __DIR__ . "/../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../../public/login.php");
    exit;
}

$seller_id = $_SESSION['id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$seller_id'");
$seller = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id='$seller_id'");
    header("Location: profile.php");
    exit;
}

include '../../public/header.php';
?>

<h2>My Profile</h2>
<form method="post">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $seller['name']; ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo $seller['email']; ?>" required><br><br>

    <button type="submit">Update</button>
</form>

<?php include '../../public/footer.php'; ?>
