<?php
session_start();
require_once __DIR__ . "/../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../../public/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $seller_id = $_SESSION['user_id'];

    $sql = "INSERT INTO products (name, price, seller_id) VALUES ('$name','$price','$seller_id')";
    mysqli_query($conn, $sql);
    header("Location: manage_products.php");
    exit;
}

include '../../public/header.php';
?>

<h2>Add Product</h2>
<form method="post">
    <label>Product Name:</label><br>
    <input type="text" name="name" required><br><br>
    
    <label>Price:</label><br>
    <input type="number" name="price" required><br><br>

    <button type="submit">Save</button>
</form>

<?php include '../../public/footer.php'; ?>
