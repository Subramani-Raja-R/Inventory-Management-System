
<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add User | Efficient IM</title>
  <link rel="stylesheet" href="dashboard.css" />
  <style>
    .container{
        display: flex;
        width: 100%;
        gap: 30px;
        margin:60px auto;
        justify-content: center;
         font-size: 0.8rem;
    }

    form{
        background-color: #323232;
        color: whitesmoke;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        width: 300px;
        height: 80px;
        padding-left: 40px;

    }
    form button{
        width: 100px;
        height: inherit;
        border: none;
        cursor: pointer;
        background-color:rgb(108, 142, 137);

    }
    form button:hover{
        background-color:whitesmoke;
        border: 3px solid #323232;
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
            <div class="container">
                    <form method="POST" action="exports/exports.php">
                        <h3>Export Orders</h3>
                        <button type="submit" name="export_orders"><h3>PDF</h3></button>
                    </form>

                    <form method="POST" action="exports/exports.php">
                        <h3>Export Products</h3>
                        <button type="submit" name="export_products"><h3>PDF</h3></button>
                    </form>

                    <form method="POST" action="exports/exports.php">
                        <h3>Export Suppliers</h3>
                        <button type="submit" name="export_suppliers"><h3>PDF</h3></button>
                    </form>
            </div>

            
        </div>
    </div>
  
</body>

</html>