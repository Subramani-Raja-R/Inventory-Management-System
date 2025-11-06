<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db/connection.php';  

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
   
    $quantity = $_POST['quantity'];
    $supplier_id = $_POST['supplier_id'];

   
    $query = "SELECT * FROM products WHERE name='$name' AND supplier_id='$supplier_id'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $error = "Product already exists for this supplier!";
    } else {
        // Insert new product into the database
        $insert_query = "INSERT INTO products (name, category, quantity, supplier_id, created_at, updated_at) 
                         VALUES ('$name', '$category', '$quantity', '$supplier_id', NOW(), NOW())";
        if ($conn->query($insert_query)) {
            $success = "Product added successfully!";
        } else {
            $error = "Error adding product: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Product | Efficient IM</title>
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
                
                <h2>Add Product</h2>
                
                <label for="name">Product Name:</label>
                <input type="text" id="name" name="name" required>

                <label for="category">Category:</label>
                <input type="text" id="category" name="category" required>


                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" required>

                <label for="supplier_id">Supplier:</label>
                <select id="supplier_id" name="supplier_id" required>
                    <option value="">Select Supplier</option>
                    <?php
                    // Fetch suppliers for dropdown
                    $suppliers_query = "SELECT id, name FROM suppliers";
                    $suppliers_result = $conn->query($suppliers_query);

                    if ($suppliers_result->num_rows > 0) {
                        while ($supplier = $suppliers_result->fetch_assoc()) {
                            echo "<option value='{$supplier['id']}'>{$supplier['name']}</option>";
                        }
                    } else {
                        echo "<option value=''>No suppliers found</option>";
                    }
                    ?>
                </select>

                <button type="submit">Add Product</button>
            </form>
        </div>
    </div>
  </div>
</body>

</html>
