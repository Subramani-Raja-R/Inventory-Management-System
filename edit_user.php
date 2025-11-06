<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db/connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM users WHERE id = $id";
    $result = $conn->query($query);
    $user = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];

    $update_query = "UPDATE users SET fname = '$fname', lname = '$lname', email = '$email', updated = NOW() WHERE id = $id";
    if ($conn->query($update_query)) {
        header("Location: view_users.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit User</title>
</head>
<body>
  <h2>Edit User</h2>
  <form method="POST">
    <label>First Name:</label>
    <input type="text" name="fname" value="<?php echo $user['fname']; ?>" required>
    <br>
    <label>Last Name:</label>
    <input type="text" name="lname" value="<?php echo $user['lname']; ?>" required>
    <br>
    <label>Email:</label>
    <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
    <br>
    <button type="submit">Update</button>
  </form>
</body>
</html>
