<?php
session_start();
// include 'header.php';
require_once("../app/config/config.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);
    // echo $email ,$password,$role;
   
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND role='$role'");
    
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // If you stored plain text password (not secure, but as per your request)
        if ($password === $user['password']) {
            // set session
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role']      = $user['role'];
            // echo $user['id'],$user['name'],$user['role'];

            // redirect based on role
            if ($user['role'] == 'user') {
                header("Location: ../app/user/user_dashboard.php");
                exit;
            } elseif ($user['role'] == 'seller') {
                header("Location: ../app/seller/seller_dashboard.php");
                exit;
            } elseif ($user['role'] == 'admin') {
    // echo "Redirecting to admin..."; 
    // exit;
      header("Location: ../app/admin/dashboard.php");
    exit;
            } else {
                $message = "Invalid role!";
            }
        } else {
            $message = "Invalid password!";
        }
    } else {
        $message = "No account found with this email and role!";
    }
}
?>
<?php include 'header.php'; ?>
<main>
    <h2>Login</h2>
    
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br>
        
        <p>Select your role:</p>
        <select name="role" required>
            <option value="user">User</option>
            <option value="seller">Seller</option>
            <option value="admin">Admin</option>
        </select>
        
        <p style="color:red;"><?php echo $message; ?></p>
        <br>
        <button type="submit">Login</button>
    </form>
</main>

<?php include 'footer.php'; ?>
