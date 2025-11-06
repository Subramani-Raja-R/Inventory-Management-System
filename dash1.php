<?php
// session_start();
// include('db/connection.php');

// // Check if the user is logged in
// if (!isset($_SESSION['username'])) {
//     header("Location: login.php");
//     exit();
// }

// $username = $_SESSION['username'];
// $query = "SELECT * FROM users WHERE email = ?";
// $stmt = $conn->prepare($query);
// $stmt->bind_param("s", $username);
// $stmt->execute();
// $user = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Inventory Management</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h1 class="logo">Efficient Inventory</h1>
            <div class="user-details">
                <img src="assets/user_placeholder.png" alt="User" class="user-avatar">
                <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                <p><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
            <div class="menu">
                <a href="dashboard.php" class="menu-item">Dashboard</a>
                <div class="menu-group">
                    <p class="menu-header">Products</p>
                    <a href="view_products.php" class="menu-item">View Products</a>
                    <a href="add_products.php" class="menu-item">Add Products</a>
                </div>
                <div class="menu-group">
                    <p class="menu-header">Suppliers</p>
                    <a href="view_suppliers.php" class="menu-item">View Suppliers</a>
                    <a href="add_suppliers.php" class="menu-item">Add Suppliers</a>
                </div>
                <div class="menu-group">
                    <p class="menu-header">Orders</p>
                    <a href="view_orders.php" class="menu-item">View Orders</a>
                    <a href="create_orders.php" class="menu-item">Create Order</a>
                </div>
                <div class="menu-group">
                    <p class="menu-header">Users</p>
                    <a href="view_users.php" class="menu-item">View Users</a>
                    <a href="add_users.php" class="menu-item">Add User</a>
                </div>
                <a href="logout.php" class="menu-item logout">Logout</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h1>
            <p>Select an option from the menu to manage your inventory.</p>
        </div>
    </div>
</body>
</html>
