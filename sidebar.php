
<?php
// session_start();

if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
?>

<div class="company">
    <h1 id="dash_head">Efficient Inventory Management</h1>
    <div class="user">
        <h4 style="color: whitesmoke;"><?php echo $_SESSION['username']; ?></h4>
        <h5 style="color: whitesmoke;">Role : <?php echo ucfirst($role); ?></h5> 
    </div>
</div>

<div class="nav_menus">
    

    <?php if ($role == 'admin') { ?>
        <a href="dashboard.php" class="menubox">DASHBOARD</a>
    <?php } ?>

    <?php if ($role == 'admin' || $role == 'inventory_manager') { ?>
        <a href="reports.php" class="menubox">REPORTS</a>
    <?php } ?>
    
    
    <?php if ($role == 'admin' || $role == 'inventory_manager') { ?>
        <p class="menubox">PRODUCTS</p>
        <a href="view_products.php" class="menubox">--VIEW PRODUCTS</a>
        <a href="add_products.php" class="menubox">--ADD PRODUCTS</a>
    <?php } ?>

    
    
    <?php if ($role == 'admin' || $role == 'inventory_manager') { ?>
        <p class="menubox">SUPPLIER</p>
        <a href="view_sup.php" class="menubox">--VIEW SUPPLIERS</a>
        <a href="add_sup.php" class="menubox">--ADD SUPPLIERS</a>
    <?php } ?>

    
    <p class="menubox">ORDERS</p>
    <?php if ($role == 'admin' || $role == 'inventory_manager'|| $role == 'user') { ?>
        <a href="view_orders.php" class="menubox">--VIEW ORDERS</a>
    <?php } ?>
    <?php if ($role == 'admin' || $role == 'user') { ?>
        <a href="create_order.php" class="menubox">--CREATE ORDER</a>
    <?php } ?>

    
    <?php if ($role == 'admin') { ?>
        <p class="menubox">USERS</p>
        <a href="view_user.php" class="menubox">--VIEW USERS</a>
        <a href="add_user.php" class="menubox">--ADD USER</a>
    <?php } ?>

</div>
