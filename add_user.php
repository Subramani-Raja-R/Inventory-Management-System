<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db/connection.php';  // Include the database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];  // Encrypt password with MD5
    $role = $_POST['role'];  // Get the role from the form

    // Check if the username or email already exists
    $query = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $error = "Username or email already exists!";
    } else {
        // Insert new user into the database, including role
        $insertQuery = "INSERT INTO users (fname, lname, email, password, role) 
                        VALUES ('$first_name', '$last_name', '$email','$password', '$role')";
        if ($conn->query($insertQuery)) {
            $success = "User added successfully!";
        } else {
            $error = "Error adding user: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add User | Efficient IM</title>
  <link rel="stylesheet" href="dashboard.css" />
  <link rel="stylesheet" href="add_user.css" />
</head>

<body>
  <div class="dashboard_main">
    <div class="left">
      <?php require 'sidebar.php'; ?>
    </div>

    <div class="right">
      <div class="navbar">
        <a href="logout.php">Logout</a>
      </div>
        <div class="addcontainer">
            
            <?php if (isset($success)) { echo "<p class='success'>$success</p>"; } ?>
            <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>

            <form method="POST" action="">
            <h2>Add User</h2>
                <label for="first_name">First Name:</label>
                <input type="text" name="first_name" required>

                <label for="last_name">Last Name:</label>
                <input type="text" name="last_name" required>

                <label for="email">Email:</label>
                <input type="email" name="email" required>

                <label for="password">Password:</label>
                <input type="password" name="password" required>

                <label for="role">Role:</label>
                <select name="role" required>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                    <option value="inventory_manager">Inventory Manager</option>
                </select>

                <button type="submit" class="btn">Add User</button>
            </form>
        </div>
    </div>
  </div>
</body>

</html>
