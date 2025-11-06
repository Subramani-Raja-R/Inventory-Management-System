<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

    require 'db/connection.php';  // Include the database connection file


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
    
        

    // Check if the username or email already exists
    $query = "SELECT * FROM suppliers WHERE email='$email'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $error = "Supplier already exists!";
    } else {
        // Insert new user into the database
        $insert_query = "INSERT INTO suppliers (name, email, phone, address, created, updated) 
                         VALUES ('$name', '$email', '$phone', '$address', NOW(), NOW())";
        if ($conn->query($insert_query)) {
            $success = "Supplier added successfully!";
        } else {
            $error = "Error adding Supplier: " . $conn->error;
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
      <?php require 'sidebar.php'; ?> <!-- Include the sidebar -->
    </div>

    <div class="right">
      <div class="navbar">
        <a href="logout.php">Logout</a>
      </div>
        <div class="addcontainer">
            
            <?php if (isset($success)) { echo "<p class='success'>$success</p>"; } ?>
            <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>

            <form method="POST" action="">
                    <h2>Add Supplier</h2>
                    <label for="name">Supplier Name:</label>
                    <input type="text" id="name" name="name" required>

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>

                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone" required>

                    <label for="address">Address:</label>
                    <textarea id="address" name="address" required></textarea>

                    <button type="submit">Add Supplier</button>
            </form>
        </div>
    </div>
  </div>
</body>

</html>
