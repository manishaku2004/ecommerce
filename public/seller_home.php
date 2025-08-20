<?php
session_start();
include 'header.php';
require_once("../app/config/config.php");

$message = "";

// Add Product
if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Image Upload
    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "images/";
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image);
    }

    $sql = "INSERT INTO products (name, price, description, image) 
            VALUES ('$name', '$price', '$description', '$image')";
    if (mysqli_query($conn, $sql)) {
        $message = "Product added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// Delete Product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    $message = "Product deleted successfully!";
}

// Update Product
if (isset($_POST['update_product'])) {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Image Update
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "images/";
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image);
        $sql = "UPDATE products SET name='$name', price='$price', description='$description', image='$image' WHERE id=$id";
    } else {
        $sql = "UPDATE products SET name='$name', price='$price', description='$description' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        $message = "Product updated successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<main>
    <h2>Manage Products</h2>
    <p style="color:green;"><?php echo $message; ?></p>

    <!-- Add Product Form -->
    <h3>Add New Product</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Product Name" required><br><br>
        <input type="number" name="price" placeholder="Price" step="0.01" required><br><br>
        <textarea name="description" placeholder="Description"></textarea><br><br>
        <input type="file" name="image"><br><br>
        <button type="submit" name="add_product">Add Product</button>
    </form>

    <hr>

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
                <td><img src='images/{$row['image']}' width='50'></td>
                <td>{$row['name']}</td>
                <td>{$row['price']}</td>
                <td>{$row['description']}</td>
                <td>
                    <a href='edit_product.php?id={$row['id']}'>Edit</a> | 
                    <a href='seller.php?delete={$row['id']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</main>

<?php include 'footer.php'; ?>
