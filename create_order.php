<?php
// Start the session
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db/connection.php'; 

// Fetch all products to display in the dropdown
$product_query = "SELECT id, name, supplier_id FROM products";
$product_result = $conn->query($product_query);

// Fetch all suppliers for mapping
$suppliers = [];
$supplier_query = "SELECT id, name FROM suppliers";
$supplier_result = $conn->query($supplier_query);
while ($row = $supplier_result->fetch_assoc()) {
    $suppliers[$row['id']] = $row['name'];
}

if (isset($_POST['place_order'])) {
    $product_id = $_POST['product_id'];
    $quantity_ordered = $_POST['quantity_ordered'];
    $supplier_id = $_POST['supplier_id'];
    $created_by = $_SESSION['username'];

    if ($product_id && $supplier_id && $quantity_ordered > 0) {
        $query = "INSERT INTO orders (product_id, supplier_id, quantity_ordered, created_by, status)
                  VALUES ('$product_id', '$supplier_id', '$quantity_ordered', '$created_by', 'pending')";
        
        if ($conn->query($query) === TRUE) {
            $success = "Order placed successfully!";
        } else {
            $error = "Error placing order: " . $conn->error;
        }
    } else {
        $error = "Invalid input. Please check your selection.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Order | Inventory Management System</title>
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="add_user.css">
  <script>
    function updateSupplier() {
        const productSelect = document.getElementById('product');
        const supplierInput = document.getElementById('supplier_id');
        const supplierNameDisplay = document.getElementById('supplier_name');
        
        // Map of product_id to supplier_id
        const productSupplierMap = <?php
            $productSupplierMap = [];
            $product_result->data_seek(0);
            while ($row = $product_result->fetch_assoc()) {
                $productSupplierMap[$row['id']] = $row['supplier_id'];
            }
            echo json_encode($productSupplierMap);
        ?>;

        // Map of supplier_id to supplier_name
        const supplierMap = <?php echo json_encode($suppliers); ?>;

        const selectedProductId = productSelect.value;
        const supplierId = productSupplierMap[selectedProductId] || '';
        supplierInput.value = supplierId;
        supplierNameDisplay.value = supplierMap[supplierId] || 'Unknown Supplier';
    }
  </script>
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

        <form action="" method="POST">
          <h2>Create Order</h2>

          <!-- Product Selection -->
          <label for="product">Product:</label>
          <select id="product" name="product_id" required onchange="updateSupplier()">
            <option value="">Select a product</option>
            <?php
            $product_result->data_seek(0);
            while ($row = $product_result->fetch_assoc()) {
                echo "<option value='{$row['id']}'>{$row['name']}</option>";
            }
            ?>
          </select>
          <br><br>

          <!-- Supplier Name (Read-Only) -->
          <label for="supplier_name">Supplier:</label>
          <input type="text" id="supplier_name" readonly>
          <input type="hidden" id="supplier_id" name="supplier_id">
          <br><br>

          <!-- Quantity Input -->
          <label for="quantity">Quantity:</label>
          <input type="number" id="quantity" name="quantity_ordered" required min="1">
          <br><br>

          <button type="submit" name="place_order">Place Order</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
