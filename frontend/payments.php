<?php
include '../backend/connect.php';
// get the id of the customer in the dashboard
$customerID = $_GET['id']; 
?>


<!DOCTYPE html>
<html lang="en">
  <head>
<!-- layout for payment section-->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Online Bank - Payments</title>
    <link rel="stylesheet" href="styles/payments.css" />
  </head>
  <body>
    <!-- top bar layout-->
    <div class="navbar">
      <div class="logo">SHW Bank</div>
      <div class="navbar-center">
        <h1>Payments</h1>
      </div>
      <div class="navbar-right">
      <a href="customerDashboard.php?id=<?php echo $customerID; ?>">← Back</a>
      </div>
    </div>
   <!-- side bar layout-->
    <div class="container">
      <div class="sidebar">
        <ul>
          <li class="active" onclick="showSection('transferMoney', this)">Transfer Money</li>
          <li onclick="showSection('depositCheque', this)">Deposit a Cheque</li> 
        </ul>
      </div>
   <!-- transfer money section-->
      <div class="main-content">
        <div id="transferMoney" class="content-section active">
          <h3>Transfer Money</h3>
          <form action="../backend/transferMoney.php" method="POST">
          <input type="hidden" name="id" value="<?php echo $customerID;?>" />

          <label for="firstName">First Name:</label>
          <input type="text" id="firstName" name="firstName" placeholder="First Name" required />

          <label for="lastName">Last Name:</label>
          <input type="text" id="lastName" name="lastName" placeholder="Last Name" required />

            <label for="fromAccount">Select Account:</label>
            <select id="fromAccount" name="fromAccount" required>
              <option value="" disabled selected>Select an account</option>
              <option value="checking">Checking Account</option>
              <option value="savings">Savings Account</option>
            </select>

            <label for="transferEmail">Recipient Email:</label>
            <input type="email" id="transferEmail" name="transferEmail" placeholder="example@email.com" required />

            <label for="transferAmount">Amount:</label>
            <input type="text" id="transferAmount" name="transferAmount" placeholder="$0.00" required />

            <label for="transferDate">Transfer Date:</label>
            <input type="date" id="transferDate" name="transferDate" required />

            <button type="submit">Confirm Transfer</button>
          </form>
        </div>
   <!-- deposit account section-->
        <div id="depositCheque" class="content-section"> 
          <h3>Deposit a Cheque</h3>
          <form action="../backend/depositCheque.php" method="POST">
          <input type="hidden" name="id" value="<?php echo $customerID;?>" />
            <label for="depositAccount">Deposit To:</label>
            <select id="depositAccount" name="depositAccount" required>
              <option value="" disabled selected>Select an account</option>
              <option value="checking">Checking Account</option>
              <option value="savings">Savings Account</option>
            </select>

            <label for="depositAmount">Amount:</label>
            <input
              type="text"
              id="depositAmount"
              name="depositAmount"
              placeholder="$0.00"
              required
            />

            <label for="depositDate">Date:</label>
            <input
              type="date"
              id="depositDate"
              name="depositDate"
              required
            />

            <button type="submit">Deposit Cheque</button>
          </form>
        </div>
      </div>
    </div>

    <script>
      //shows section selected by the customer
      function showSection(sectionId, clickedElement) {
        //removes active from sections that were not selected
        const sections = document.querySelectorAll(".content-section");
        sections.forEach((sec) => sec.classList.remove("active"));
  //removes active from sections that were not selected
        document.getElementById(sectionId).classList.add("active");

        const sidebarItems = document.querySelectorAll(".sidebar li");
        //removes active from sections that were not selected
        sidebarItems.forEach((item) => item.classList.remove("active"));

        clickedElement.classList.add("active");
      }
    </script>
  </body>
</html>
