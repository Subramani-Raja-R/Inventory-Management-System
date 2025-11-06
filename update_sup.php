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
    $email = $_POST['email']; 
    $phone = $_POST['phone']; 
    $address = $_POST['address']; 


    $update_query = "UPDATE suppliers SET name = '$name', email = '$email', phone = '$phone', address = '$address', updated = NOW() WHERE id = $id";
    
    if ($conn->query($update_query)) {
        header("Location: view_sup.php");
        exit();
    } else {
        echo "Error updating supplier: " . $conn->error;
    }
}
?>
