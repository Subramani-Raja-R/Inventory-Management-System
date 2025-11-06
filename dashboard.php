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
  <title>Dash Board | Efficient IM</title>
  <link rel="stylesheet" href="dashboard.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Include Chart.js -->
  <style>
    canvas {
      -moz-user-select: none;
      -webkit-user-select: none;
      -ms-user-select: none;
      user-select: none;
    }
  </style>
</head>

<body>
  <div class="dashboard_main">
    <div class="left">

      <?php require 'sidebar.php' ?>

    </div>
    <div class="right">
      <div class="navbar">
        <a href="logout.php">Logout</a>
      </div>
      <div id="dash_container" style="margin:auto;">
        <h1>Dashboard</h1>

        <!-- Line Chart for Orders -->
        <!-- <div style="width: 50%; float: left;">
          <h2>Orders Overview</h2>
          <canvas id="ordersLineChart"></canvas>
        </div> -->
        <h2>Product Distribution</h2>
        <!-- Pie Chart for Products -->
        <div style="width: 30%; align-items:center">
          
          <canvas id="productsPieChart"></canvas>
        </div>

        <script>
          // Fetch Orders Data (for Line Chart)
          // fetch('get_orders_chart.php') // PHP file for retrieving order data
          //   .then(response => response.json())
          //   .then(data => {
          //     const months = data.months;
          //     const orderCounts = data.orderCounts;

          //     // Create the Line Chart with dynamic data
          //     const orderData = {
          //       labels: months,
          //       datasets: [{
          //         label: 'Number of Orders',
          //         data: orderCounts,
          //         fill: false,
          //         borderColor: 'rgb(75, 192, 192)',
          //         tension: 0.1
          //       }]
          //     };

          //     const configLineChart = {
          //       type: 'line',
          //       data: orderData,
          //       options: {
          //         scales: {
          //           y: {
          //             beginAtZero: true
          //           }
          //         }
          //       }
          //     };

          //     const ordersLineChart = new Chart(
          //       document.getElementById('ordersLineChart'),
          //       configLineChart
          //     );
          //   });

          // Fetch Products Data (for Pie Chart)
          fetch('get_products_chart.php') // PHP file for retrieving product data
            .then(response => response.json())
            .then(data => {
              const productNames = data.productNames;
              const productQuantities = data.productQuantities;

              // Create the Pie Chart with dynamic data
              const productData = {
                labels: productNames,
                datasets: [{
                  label: 'Product Distribution',
                  data: productQuantities,
                  backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0']
                }]
              };

              const configPieChart = {
                type: 'pie',
                data: productData
              };

              const productsPieChart = new Chart(
                document.getElementById('productsPieChart'),
                configPieChart
              );
            });
        </script>
      </div>

    </div>
  </div>
</body>

</html>