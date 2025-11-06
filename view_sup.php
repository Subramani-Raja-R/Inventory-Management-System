<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db/connection.php'; 

$query = "SELECT id, name, email, phone, address, created, updated FROM suppliers";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>View Suppliers | Efficient IM</title>
  <link rel="stylesheet" href="dashboard.css" />
  <link rel="stylesheet" href="table.css" />
  <link rel="stylesheet" href="add_user.css" />
  
  <script>
    function openEditModal(id, name, email, phone, address) {
        document.getElementById('edit-modal').style.display = 'block';
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-email').value = email;
        document.getElementById('edit-phone').value = phone;
        document.getElementById('edit-address').value = address;
    }

    function closeEditModal() {
        document.getElementById('edit-modal').style.display = 'none';
    }
  </script>
  <style>
    
    #edit-modal {
      display: none;
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      box-shadow: 0px 10px 50px rgba(0, 0, 0, 0.2);
      z-index: 1000;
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
            <h2>Suppliers List</h2>

            <?php if ($result->num_rows > 0) { ?>
                <table>
                <thead>
                    <tr>
                    <th>S.NO</th>
                    <th>Supplier Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Created Time</th>
                    <th>Updated Time</th>
                    <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo $row['address']; ?></td>
                        <td><?php echo $row['created']; ?></td>
                        <td><?php echo $row['updated']; ?></td>
                        <td>
                            <a href="javascript:void(0);" 
                               onclick="openEditModal('<?php echo $row['id']; ?>', '<?php echo $row['name']; ?>', '<?php echo $row['email']; ?>', '<?php echo $row['phone']; ?>', '<?php echo $row['address']; ?>')">Edit</a> | 
                            <a href="delete_sup.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this supplier?');">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
                </table>
            <?php } else { ?>
                <p>No Suppliers found.</p>
            <?php } ?>
        </div>
    </div>

    <div id="edit-modal">
        
        <form method="POST" action="update_sup.php">
        <span class="close-btn" onclick="closeEditModal()">X</span>
        <h3>Edit Supplier</h3>
            <input type="hidden" id="edit-id" name="id">
            <label for="edit-name">Supplier Name:</label>
            <input type="text" id="edit-name" name="name" required>
            
            <label for="edit-email">Email:</label>
            <input type="email" id="edit-email" name="email" required>
            
            <label for="edit-phone">Phone:</label>
            <input type="text" id="edit-phone" name="phone" required>
            
            <label for="edit-address">Address:</label>
            <input type="text" id="edit-address" name="address" required>
            
            <button type="submit">Update</button>
        </form>
    </div>
  </div>
</body>

</html>
