<?php
session_start();
include('./includes/header.html');
require('mysql_connect.php');

if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role']; // admin or user
    $user = mysqli_real_escape_string($dbc, $_POST['username']);
    $pass = $_POST['password'];

    if ($role === 'admin') {
        $query = "SELECT * FROM administrator WHERE username='$user'";
        $result = mysqli_query($dbc, $query);
        $row = mysqli_fetch_assoc($result);
        
        if ($row && sha1($pass) === $row['password']) {
            $_SESSION['username'] = $user;
            $_SESSION['role'] = 'admin';
            // Option: save admin_id 
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid admin credentials.";
        }
    } elseif ($role === 'user') {
        $query = "SELECT * FROM customer WHERE username='$user'";
        $result = mysqli_query($dbc, $query);
        $row = mysqli_fetch_assoc($result);
        
        if ($row && password_verify($pass, $row['password'])) {
            $_SESSION['username'] = $user;
            $_SESSION['role'] = 'user';
            $_SESSION['customer_id'] = $row['customer_id'];  // **simpan customer_id**
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid user credentials.";
        }
    } else {
        $error = "Please select a valid role.";
    }
}
?>


<div class="login-container">
  <form class="login-form" action="" method="post">
    <h2>Login</h2>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    
    <select name="role" required>
      <option value="">-- Login As --</option>
      <option value="admin">Admin</option>
      <option value="user">User</option>
    </select>

    <input type="text" name="username" placeholder="Username" required />
    <input type="password" name="password" placeholder="Password" required />
    <button class="btn-gym" type="submit">Login</button>

    <p><a href='register.php'>Admin Register</a> | <a href='useregister.php'>User Register</a></p>
  </form>
</div>

<?php include('./includes/footer.html'); ?>
