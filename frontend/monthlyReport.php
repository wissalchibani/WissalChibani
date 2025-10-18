<?php
include '../backend/connect.php';
//Gets customer whos logged in's ID
$customerID = $_GET['id']; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Monthly Report</title>
  <link rel="stylesheet" href="styles/monthlyreport.css"/>
</head>
<body>
  <!-- top bar layout -->
  <nav class="navbar">
    <div class="navbar-left">
      <span class="logo">SHW BANK</span>
    </div>
    <div class="navbar-center">
      <h1>Monthly Report</h1>
    </div>
    <div class="navbar-right">
      <a href="customerDashboard.php?id=<?php echo $customerID; ?>" class="back-btn">← Back</a>
    </div>
  </nav>

  <!-- layout for monthly report page -->
  <main class="main-content">
    <div class="content-section active">
      <h3>View Transactions for a Specific Date</h3>

      <form id="reportForm">
<!-- allows to use customer id who is logged in in the backend -->
        <input type="hidden" name="customerID" value="<?php echo $customerID; ?>" />
        <label for="reportDate">Select a Date:</label>
        <input type="date" id="reportDate" name="reportDate" required />
        <button type="submit">Generate Report</button>
      </form>

      <div id="reportResult" style="display: none;">
        <h3 id="reportTitle">Transaction History</h3>
        <table class="history-table">
          <thead>
            <tr>
              <th>Amount</th>
              <th>Type</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody id="transactionRows">
            <!-- transaction info layout -->
          </tbody>
          <tfoot>
            <tr class="total-row">
              <td colspan="3" id="monthlyTotal" style="text-align: right;"></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </main>

  <script>
  // Get important html sections from the page
  const form = document.getElementById('reportForm');
  const reportResult = document.getElementById('reportResult');
  const transactionRows = document.getElementById('transactionRows');
  const reportTitle = document.getElementById('reportTitle');
  const monthlyTotal = document.getElementById('monthlyTotal');

  // when form is submitted stops page from refreshing
  form.addEventListener('submit', function(e) {
    e.preventDefault(); 

    // Get data from form
    const formData = new FormData(form); 

    // data collected is sent to updateMonthlyReport.css
    fetch('../backend/updateMonthlyReport.php', {
      method: 'POST',
      body: formData
    })
    // Convert response to JSON
    .then(res => res.json()) 
    .then(data => {
      // Clear old results
      transactionRows.innerHTML = ''; 

      // display transaction details
      if (data.transactions && data.transactions.length > 0) {
        reportTitle.textContent = `Transaction History for ${data.year}-${data.month}`;

        data.transactions.forEach(t => {
          transactionRows.innerHTML += `
            <tr>
              <td>$${parseFloat(t.Amount).toFixed(2)}</td>
              <td>${t.Type}</td>
              <td>${t.Date}</td>
            </tr>
          `;
        });

        monthlyTotal.textContent = `Total Monthly Spendings: $${data.total}`;
        reportResult.style.display = 'block';
      } else {
        // show "no transaction found for..." message if no info is found
        reportTitle.textContent = `No transactions found for ${data.year}-${data.month}`;
        monthlyTotal.textContent = '';
        reportResult.style.display = 'block';
      }
    })
    .catch(err => {
      // error message
      console.error('Error fetching report:', err);
      reportResult.style.display = 'none';
    });
  });
</script>
