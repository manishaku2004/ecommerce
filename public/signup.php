<?php
include 'header.php';
require_once("../app/config/config.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $roll     = mysqli_real_escape_string($conn, $_POST['roll']);
    $password = $_POST['password'];

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "Email already registered!";
    } else {
        $sql = "INSERT INTO users (name, email, role, password) 
                VALUES ('$name', '$email', '$roll', '$password')";
        if (mysqli_query($conn, $sql)) {
            
            // ✅ Use $roll (the value selected in signup form)
            if ($roll == 'user') {
                header("Location: user_home.php");
                exit;
            } elseif ($roll == 'seller') {
                header("Location: ../app/seller/seller_dashboard.php");
                exit;
            } elseif ($roll == 'admin') {
                header("Location: ../app/admin/dashboard.php");
                exit;
            } else {
                $message = "Invalid role!";
            }
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<main>
    <h2>Signup</h2>
    <p style="color:red;"><?php echo $message; ?></p>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <p>Select your role:</p>
        <select name="roll" required>
            <option value="user">User</option>
            <option value="seller">Seller</option>
            <option value="admin">Admin</option>
        </select><br><br>
        <button type="submit">Signup</button>
    </form>
</main>

<?php include 'footer.php'; ?>
