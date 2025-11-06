<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $role= $_POST['role'];

    $update_query = "UPDATE users SET fname = '$fname', lname = '$lname', email = '$email', role = '$role', updated = NOW() WHERE id = $id";
    if ($conn->query($update_query)) {
        header("Location: view_user.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

