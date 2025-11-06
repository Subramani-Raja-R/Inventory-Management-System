<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db/connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $delete_query = "DELETE FROM suppliers WHERE id = $id";
    if ($conn->query($delete_query)) {
        header("Location: view_sup.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    header("Location: view_sup.php");
    exit();
}
?>
