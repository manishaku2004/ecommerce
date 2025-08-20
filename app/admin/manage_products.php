<?php
session_start();

Only admin allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../public/login.php");
    exit;
}

// Config + Header
require_once __DIR__ . "/../config/config.php";
include __DIR__ . "/../../public/header.php";

$message = "";

// Delete Product
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    $message = "Product deleted successfully!";
}

// Update Product
if (isset($_POST['update_product'])) {
    $id = (int) $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if (!empty($_FILES['image']['name'])) {
        $target_dir = __DIR__ . "/../../public/images/";
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image);

        $sql = "UPDATE products 
                SET name='$name', price='$price', description='$description', image='$image' 
                WHERE id=$id";
    } else {
        $sql = "UPDATE products 
                SET name='$name', price='$price', description='$description' 
                WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        $message = "Product updated successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<main>
    <h2>Manage Products (Admin)</h2>
    <p style="color:green;"><?php echo $message; ?></p>

    <!-- Products Table -->
    <h3>Product List</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Price (₹)</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td><img src='../../public/images/{$row['image']}' width='50'></td>
                <td>{$row['name']}</td>
                <td>{$row['price']}</td>
                <td>{$row['description']}</td>
                <td>
                    <a href='edit_product.php?id={$row['id']}'>Edit</a> | 
                    <a href='manage_products.php?delete={$row['id']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</main>

<?php include __DIR__ . "/../../public/footer.php"; ?>
