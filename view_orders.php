<?php
// Start the session
session_start();
if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];
$username = $_SESSION['username'];
require 'db/connection.php'; 



// Fetch all orders
define("STATUS_COMPLETED", "completed");
if ($role == 'admin' || $role == 'inventory_manager') {
    // Admin and Inventory Manager: View all orders
    $order_query = "SELECT o.id, p.name AS product_name, p.quantity AS product_stock, o.quantity_ordered, o.quantity_received, s.name AS supplier_name, o.status, o.created_by, o.created_at, o.updated_at
                    FROM orders o
                    JOIN products p ON o.product_id = p.id
                    JOIN suppliers s ON o.supplier_id = s.id";
} else {
    // Non-admin users: View only their own orders
    $order_query = "SELECT o.id, p.name AS product_name, p.quantity AS product_stock, o.quantity_ordered, o.quantity_received, s.name AS supplier_name, o.status, o.created_by, o.created_at, o.updated_at
                FROM orders o
                JOIN products p ON o.product_id = p.id
                JOIN suppliers s ON o.supplier_id = s.id
                WHERE o.created_by = '" . $_SESSION['username'] . "' LIMIT 0, 25;";
// Directly use the session variable
}
$order_result = $conn->query($order_query);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $order_id = $_POST['order_id'];
    $quantity_received = (int)$_POST['quantity_received'];

    // Fetch the order details and current stock
    $fetch_order_query = "SELECT o.quantity_ordered, o.quantity_received, p.quantity AS product_stock
                          FROM orders o
                          JOIN products p ON o.product_id = p.id
                          WHERE o.id = ?";
    $stmt = $conn->prepare($fetch_order_query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();

    if ($order) {
        $total_quantity_received = $order['quantity_received'] + $quantity_received;

        // Validate stock and order constraints
        if ($quantity_received > $order['product_stock']) {
            $error = "Error: Delivered quantity exceeds available stock.";
        } elseif ($total_quantity_received > $order['quantity_ordered']) {
            $error = "Error: Total delivered quantity cannot exceed the ordered quantity.";
        } else {
            $quantity_remaining = $order['quantity_ordered'] - $total_quantity_received;
            $new_status = ($quantity_remaining > 0) ? 'pending' : 'completed';

            // Update the order details in the database
            $update_order_query = "UPDATE orders SET quantity_received = ?, status = ?, updated_at = NOW() WHERE id = ?";
            $update_stmt = $conn->prepare($update_order_query);
            $update_stmt->bind_param("isi", $total_quantity_received, $new_status, $order_id);

            // Deduct stock from the products table
            $update_stock_query = "UPDATE products SET quantity = quantity - ? WHERE id = (SELECT product_id FROM orders WHERE id = ?)";
            $update_stock_stmt = $conn->prepare($update_stock_query);
            $update_stock_stmt->bind_param("ii", $quantity_received, $order_id);

            if ($update_stmt->execute() && $update_stock_stmt->execute()) {
                header("Location: view_orders.php");
                exit();
            } else {
                $error = "Failed to update the order.";
            }

            $update_stmt->close();
            $update_stock_stmt->close();
        }
    } else {
        $error = "Order not found.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Orders | Inventory Management System</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="add_user.css">
    <link rel="stylesheet" href="table.css">

    <style>
        .popup_content {
            max-height: 80%;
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

    <script>
        function openUpdatePopup(orderId, productName, quantityOrdered, currentQtyReceived,productStock) {
            const popup = document.getElementById('updatePopup');
            popup.style.display = 'block';
            document.getElementById('order_id').value = orderId;
            document.getElementById('product_name').innerText = productName;
            document.getElementById('quantity_ordered').innerText = quantityOrdered;
            document.getElementById('current_qty_received').innerText = currentQtyReceived;
            document.getElementById('product_stock').innerText = productStock;
        }

        function closePopup() {
            document.getElementById('updatePopup').style.display = 'none';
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

        <div id="tab_con">
            <h2>View Orders</h2>

            <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>

            <table border="1">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty Ordered</th>
                        <th>Qty Received</th>
                        <th>Supplier</th>
                        <th>Status</th>
                        <th>Ordered By</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <?php if ($role == 'admin' || $role == 'inventory_manager') { ?>
                            <th>Action</th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $order_result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['product_name']; ?></td>
                            <td><?php echo $row['quantity_ordered']; ?></td>
                            <td><?php echo $row['quantity_received']; ?></td>
                            <td><?php echo $row['supplier_name']; ?></td>
                            <td>
                                <?php echo isset($row['status']) ? $row['status'] : 'N/A'; ?>
                            </td>
                            <td><?php echo $row['created_by']; ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                            <td><?php echo $row['updated_at']; ?></td>
                            <?php if ($role == 'admin' || $role == 'inventory_manager') { ?>
                                <td>
                                    <?php if (isset($row['status']) && $row['status'] !== STATUS_COMPLETED) { ?>
                                        <button onclick="openUpdatePopup(<?php echo $row['id']; ?>, '<?php echo $row['product_name']; ?>', <?php echo $row['quantity_ordered']; ?>, <?php echo $row['quantity_received']; ?>,<?php echo $row['product_stock']; ?>)">Update</button>
                                    <?php } else { ?>
                                        Completed
                                    <?php } ?>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <!-- Update Popup -->
            <div id="updatePopup" class="popup" style="display: none;">
                <div class="popup_content">
                    <form action="" method="POST">
                        <span class="close-btn" onclick="closePopup()">X</span>
                        <h3>Update Quantity Delivered</h3>
                        <input type="hidden" name="order_id" id="order_id">
                        <p>Product: <span id="product_name"></span></p>
                        <p>Quantity Ordered: <span id="quantity_ordered"></span></p>
                        <p>Current Quantity Received: <span id="current_qty_received"></span></p>
                        <p>Current Stock: <span id="product_stock"></span></p>
                        <label for="quantity_received">Add Quantity Delivered:</label>
                        <input type="number" name="quantity_received" id="quantity_received" required min="1">
                        <br><br>
                        <button type="submit" name="update_order">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
