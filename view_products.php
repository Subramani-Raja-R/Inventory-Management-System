<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db/connection.php'; 

$query = "SELECT p.id, p.name, p.category, p.quantity, s.name AS supplier_name, p.created_at, p.updated_at 
          FROM products p 
          JOIN suppliers s ON p.supplier_id = s.id
          ORDER BY p.id ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>View Products | Efficient IM</title>
  <link rel="stylesheet" href="dashboard.css" />
  <link rel="stylesheet" href="table.css" />
  <link rel="stylesheet" href="add_user.css" />
  
  <script>
    function openEditModal(id, name, category,quantity, supplier_id) {
        document.getElementById('edit-modal').style.display = 'block';
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-category').value = category;
        // document.getElementById('edit-price').value = price;
        document.getElementById('edit-quantity').value = quantity;
        document.getElementById('edit-supplier-id').value = supplier_id;
    }

    function closeEditModal() {
        document.getElementById('edit-modal').style.display = 'none';
    }
  </script>
  <style>
    #edit-modal {
        
        /* width: 90%;
        max-width: 700px; */
        max-height: 80%;
      display: none;
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      box-shadow: 0px 10px 50px rgba(0, 0, 0, 0.2);
      z-index: 1000;
      overflow-y: scroll;
    }

    .close-btn {
      cursor: pointer;
      text-align: center;
      color: red;
      padding: 20px;
      border: red solid 1px;
    }

    .close-btn:hover {
      color: darkred;
    }


  </style>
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
        <div id="tab_con">
            <h2>Products List</h2>

            <?php if ($result->num_rows > 0) { ?>
                <table>
                <thead>
                    <tr>
                    <th>S.NO</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <!-- <th>Price</th> -->
                    <th>Quantity</th>
                    <th>Supplier</th>
                    <th>Created Time</th>
                    <th>Updated Time</th>
                    <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                   
                    while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['category']; ?></td>
                        
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo $row['supplier_name']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td><?php echo $row['updated_at']; ?></td>

                        <td>
                            <a href="javascript:void(0);" 
                            onclick="openEditModal(
                                '<?php echo htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?>',
                                '<?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>',
                                '<?php echo htmlspecialchars($row['category'], ENT_QUOTES, 'UTF-8'); ?>',
                               
                                '<?php echo htmlspecialchars($row['quantity'], ENT_QUOTES, 'UTF-8'); ?>',
                                '<?php echo htmlspecialchars($row['supplier_name'], ENT_QUOTES, 'UTF-8'); ?>'
                            )">Edit</a> | 
                            <a href="delete_product.php?id=<?php echo $row['id']; ?>" 
                            onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                        </td>

                        
                    </tr>
                    <?php } ?>
                </tbody>
                </table>
            <?php } else { ?>
                <p>No products found.</p>
            <?php } ?>
        </div>
    </div>
    <div id="edit-modal-overlay"></div>
    <div id="edit-modal">
        <form method="POST" action="update_product.php">
            <span class="close-btn" onclick="closeEditModal()">X</span>
            <h3>Edit Product</h3>
            <input type="hidden" id="edit-id" name="id">
            <label>Product Name:</label>
            <input type="text" id="edit-name" name="name" required>
            <br>
            <label>Category:</label>
            <input type="text" id="edit-category" name="category" required>
            <br>
            <!-- <label>Price:</label>
            <input type="number" step="0.01" id="edit-price" name="price" required>
            <br> -->
            <label>Quantity:</label>
            <input type="number" id="edit-quantity" name="quantity" required>
            <br>
            <label>Supplier:</label>
            <select id="edit-supplier-id" name="supplier_id" required>
                <?php
                // Fetch suppliers for dropdown
                $suppliers_query = "SELECT id, name FROM suppliers";
                $suppliers_result = $conn->query($suppliers_query);

                while ($supplier = $suppliers_result->fetch_assoc()) {
                    echo "<option value='{$supplier['id']}'>{$supplier['name']}</option>";
                }
                ?>
            </select>
            <br>
            <button type="submit">Update</button>
        </form>
    </div>
  </div>
</body>

</html>
