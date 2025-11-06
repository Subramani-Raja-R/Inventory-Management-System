<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db/connection.php'; 

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $delete_query = "DELETE FROM products WHERE id = $id";

    if ($conn->query($delete_query)) {
        header("Location: view_products.php"); 
        exit();
    } else {
        echo "Error deleting product: " . $conn->error;
    }
} else {
    echo "Invalid product ID.";
}
?>
