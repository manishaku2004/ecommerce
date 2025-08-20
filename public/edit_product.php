<?php
session_start();
include 'header.php';
require_once("../app/config/config.php");

$id = $_GET['id'];
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));

if (!$product) {
    die("Product not found!");
}
?>

<main>
    <h2>Edit Product</h2>
    <form method="POST" action="seller.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
        <input type="text" name="name" value="<?php echo $product['name']; ?>" required><br><br>
        <input type="number" name="price" value="<?php echo $product['price']; ?>" step="0.01" required><br><br>
        <textarea name="description"><?php echo $product['description']; ?></textarea><br><br>
        <img src="images/<?php echo $product['image']; ?>" width="100"><br><br>
        <input type="file" name="image"><br><br>
        <button type="submit" name="update_product">Update Product</button>
    </form>
</main>

<?php include 'footer.php'; ?>
