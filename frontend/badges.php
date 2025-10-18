<?php
include '../backend/connect.php';
// get the id of the customer in the dashboard
$customerID = $_GET['id']; 
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Badges Criteria</title>
    <link rel="stylesheet" href="styles/badges.css" />
  </head>
  <body>

    <nav class="navbar">
      <div class="navbar-left">
        <span class="logo">SHW BANK</span>
      </div>
      <div class="navbar-center">
        <h1>Badges</h1>
      </div>
      <div class="navbar-right">
      <a href="customerDashboard.php?id=<?php echo $customerID; ?>">← Back</a>
      </div>
    </nav>


    <div class="container">

      <aside class="sidebar">
        <ul>
          <li class="active" onclick="showSection('bronze')">Bronze</li>
          <li onclick="showSection('silver')">Silver</li>
          <li onclick="showSection('gold')">Gold</li>
          <li onclick="showSection('platinum')">Platinum</li>
          <li onclick="showSection('diamond')">Diamond</li>
        </ul>
      </aside>

      <main class="main-content">

        <div id="bronze" class="content-section active">
          <h3>Bronze Criteria</h3>
          <h4>In order to recieve the bronze badge, the customer would need to spend more than $2500 a month.</h4>
          <h4>Badge:</h4>
          <img src = "images/bronzeBadge.png" alt="Bronze Badge" width = "150" />
        </div>


        <div id="silver" class="content-section">
            <h3>Silver Criteria</h3>
            <h4>In order to recieve the silver badge, the customer would need to spend less than $2500 a month.</h4>
            <h4>Badge:</h4>
            <img src = "images/silverBadge.png" alt="Silver Badge" width = "250" />
        </div>

        <div id="gold" class="content-section">
            <h3>Gold Criteria</h3>
            <h4>In order to recieve the gold badge, the customer would need to spend less than $1750 a month.</h4>
            <h4>Badge:</h4>
            <img src = "images/goldBadge.png" alt="Gold Badge" width = "250" />
        </div>

        <div id="platinum" class="content-section">
            <h3>Platinum Criteria</h3>
            <h4>In order to recieve the platinum badge, the customer would need to spend less than $1000.</h4>
            <h4>Badge:</h4>
            <img src = "images/platinumBadge.png" alt="Platinum Badge" width = "200" />
        </div>

        <div id="diamond" class="content-section">
            <h3>Diamond Criteria</h3>
            <h4>In order to recieve the diamond badge, the customer would need to spend less than $250 a month.</h4>
            <h4>Badge:</h4>
            <img src = "images/diamondBadge.png" alt="Diamond Badge" width = "200" />
        </div>

    <script>
      function showSection(id) {
        const sections = document.querySelectorAll(".content-section");
        sections.forEach((s) => s.classList.remove("active"));

        const buttons = document.querySelectorAll(".sidebar li");
        buttons.forEach((b) => b.classList.remove("active"));

        document.getElementById(id).classList.add("active");
        event.target.classList.add("active");
      }
    </script>
  </body>
</html>
