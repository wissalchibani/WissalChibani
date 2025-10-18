<?php
$customerID = $_GET['id'];
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Account History</title>
    <link rel="stylesheet" href="styles/accounthistory.css" />
  </head>
  <body>
    <!-- top barr -->
    <nav class="navbar">
      <div class="navbar-left">
        <span class="logo">SHW BANK</span>
      </div>
      <div class="navbar-center">
        <h1>Account History</h1>
      </div>
      <div class="navbar-right">
        <a href="customerDashboard.php?id=<?php echo $customerID; ?>">← Back</a>
      </div>
    </nav>

    <!-- side bar layout with contents -->
    <div class="container">
      <aside class="sidebar">
        <ul>
          <li onclick="showSection('loan')">Loan History</li>
          <li onclick="showSection('transaction')">Transaction History</li>
        </ul>
      </aside>

      <main class="main-content">

<!-- layout for loan history -->
<div id="loan" class="content-section">
  <h3>Loan History</h3>
  <table class="history-table">
    <thead>
      <tr>
        <th>Loan Type</th>
        <th>Amount</th>
        <th>Duration</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php
        //allows to retrivee customer ID in backend
        $_POST['id'] = $customerID; 
        include '../backend/loanHistory.php';
      ?>
    </tbody>
  </table>
</div>

        <!-- transaction hostory layout -->
<div id="transaction" class="content-section">
  <h3>Transaction History</h3>
  <table class="history-table">
    <thead>
      <tr>
        <th>Amount</th>
        <th>Type</th> 
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php
      //allows to retrieve customer id who is logged in
        $_POST['id'] = $customerID; 
        include '../backend/transactionHistory.php';
      ?>
    </tbody>
  </table>
</div>


    <script>
      //Shows which sections the customer wishes to view
      function showSection(id) {
        const sections = document.querySelectorAll(".content-section");
        //removes the active so they are not present
        sections.forEach((s) => s.classList.remove("active"));

        const buttons = document.querySelectorAll(".sidebar li");
        buttons.forEach((b) => b.classList.remove("active"));
        //activates the section customer wishes to see. 
        document.getElementById(id).classList.add("active");
        event.target.classList.add("active");
      }
    </script>
  </body>
</html>
