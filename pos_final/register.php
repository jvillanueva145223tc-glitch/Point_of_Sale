<?php
session_start();
include "db_connect.php";

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = $_POST['password']; // store plain text password
    $full_name = $_POST['full_name'];
    $role = $_POST['role'];

    $sql = "INSERT INTO users (username, PASSWORD, full_name, ROLE) 
            VALUES ('$username', '$password', '$full_name', '$role')";

    if(mysqli_query($conn, $sql)){
        // redirect to login page after registration
        header("Location: login.php");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Register</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <label>Username</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <label>Full Name</label><br>
    <input type="text" name="full_name" required><br><br>

    <label>Role</label><br>
    <select name="role" required>
        <option value="admin">Admin</option>
        <option value="cashier">Cashier</option>
    </select><br><br>

    <button type="submit" name="register">Register</button>
</form>

<br>
<a href="login.php">Already have an account? Login here</a>

</body>
</html>