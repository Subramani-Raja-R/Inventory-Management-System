<?php

include('db/connection.php');
$query = 'select * from users;';

  $stmt = $conn->prepare($query);

  if (!$stmt) {
    die("Prepare failed: " . $conn->error);  // This will show the SQL error
  }

  

  $stmt->execute();
  $result = $stmt->get_result();
  var_dump($result);

  $user=$result->fetch_assoc();
  print_r($user);
?>