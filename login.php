<?php
session_start();
require 'db/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];


    $query = "SELECT * FROM users WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $password); // Binding parameters
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['username'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        if ($_SESSION['role'] == 'admin') {
            header("Location: dashboard.php");
            exit();
        }
        if ($_SESSION['role'] == 'inventory_manager') {
            header("Location: view_orders.php");
            exit();
        }
        if ($_SESSION['role'] == 'user') {
            header("Location: create_order.php");
            exit();
        }

    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Inventory Management</title>
    <link rel="stylesheet" href="login.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous" />
</head>

<body>
    <div class="login-container">
        <h1>Efficient Inventory Management</h1>
        <form action="login.php" method="POST" class="login-fmm">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required class="form-control" />
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required class="form-control" />
            </div>
            <button class="login-btn" type="submit" name="submit">Login</button>
            <?php if (isset($error)) {
                echo "<p class='error'>$error</p>";
            } ?>
        </form>
    </div>
</body>

</html>