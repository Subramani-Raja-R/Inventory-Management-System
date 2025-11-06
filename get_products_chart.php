<?php
require 'db/connection.php';

$query = "SELECT p.name AS product_name, SUM(o.quantity_received) AS total_quantity
          FROM products p
          JOIN orders o ON p.id = o.product_id
          GROUP BY p.name";

$result = $conn->query($query);

$productNames = [];
$productQuantities = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Populate product names and quantities
        $productNames[] = $row['product_name'];
        $productQuantities[] = $row['total_quantity'];
    }
} else {
    echo "No product data found.";
}

$response = [
    'productNames' => $productNames,
    'productQuantities' => $productQuantities
];

echo json_encode($response); 
?>
