<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db/connection.php'; 

$query = "SELECT id, fname, lname, email, password, role, created, updated FROM users";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>View Users | Efficient IM</title>
  <link rel="stylesheet" href="dashboard.css" />
  <link rel="stylesheet" href="table.css" />
  <link rel="stylesheet" href="add_user.css" />
  
  <script>
    function openEditModal(id, fname, lname, email, role) {
        document.getElementById('edit-modal').style.display = 'block';
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-fname').value = fname;
        document.getElementById('edit-lname').value = lname;
        document.getElementById('edit-email').value = email;
        document.getElementById('edit-role').value = role;  // Set role in the modal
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
            <h2>Users List</h2>

            <?php if ($result->num_rows > 0) { ?>
                <table>
                <thead>
                    <tr>
                    <th>S.NO</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Role</th> <!-- Add role column -->
                    <th>Created Time</th>
                    <th>Updated Time</th>
                    <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['fname']; ?></td>
                        <td><?php echo $row['lname']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['role']; ?></td> <!-- Display user role -->
                        <td><?php echo $row['created']; ?></td>
                        <td><?php echo $row['updated']; ?></td>
                        <td>
                        <a href="javascript:void(0);" 
                        onclick="openEditModal('<?php echo $row['id']; ?>', '<?php echo $row['fname']; ?>', '<?php echo $row['lname']; ?>', '<?php echo $row['email']; ?>', '<?php echo $row['role']; ?>')">Edit</a>|
                            <a href="delete_user.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
                </table>
            <?php } 
            else { ?>
                <p>No users found.</p>
            <?php } ?>
        </div>
    </div>
    <div id="edit-modal-overlay"></div>
    <div id="edit-modal">
        <form method="POST" action="update_user.php">
            <span class="close-btn" onclick="closeEditModal()">X</span>
            <h3>Edit User</h3>
            <input type="hidden" id="edit-id" name="id">
            <label>First Name:</label>
            <input type="text" id="edit-fname" name="fname" required>
            <br>
            <label>Last Name:</label>
            <input type="text" id="edit-lname" name="lname" required>
            <br>
            <label>Email:</label>
            <input type="email" id="edit-email" name="email" required>
            <br>
            <label for="role">Role:</label>
            <select id="edit-role" name="role" required>
                <option value="admin">Admin</option>
                <option value="user">User</option>
                <option value="inventory_manager">Inventory Manager</option>
            </select>
            <br>
            <button type="submit">Update</button>
        </form>
    </div>
  </div>
</body>

</html>
