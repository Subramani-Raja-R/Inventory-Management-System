<?php
session_start();


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    
    $quantity = $_POST['quantity'];
    $supplier_id = $_POST['supplier_id'];


    $update_query = "UPDATE products 
                     SET name = '$name', category = '$category', quantity = $quantity, supplier_id = $supplier_id, updated_at = NOW() 
                     WHERE id = $id";

    if ($conn->query($update_query)) {
        header("Location: view_products.php");
        exit();
    } else {
        echo "Error updating product: " . $conn->error;
    }
} else {
    echo "Invalid request method.";
}
?>
