<?php
include '../backend/connect.php';

$employeeID = $_GET['id']; 
// Get all customers for dropdown
$customers = $conn->query("SELECT Customer_ID, FirstName, LastName 
                           FROM PERSON 
                          INNER JOIN CUSTOMER ON PERSON.ID = CUSTOMER.Customer_ID");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Employee - Monthly Summary</title>
  <link rel="stylesheet" href="styles/employeeMonthlyreport.css"/>
</head>
<body>
  <nav class="navbar">
    <div class="navbar-left">
      <span class="logo">SHW BANK</span>
    </div>
    <div class="navbar-center">
      <h1>Employee - View Customer Monthly Report</h1>
    </div>
    <div class="navbar-right">
    <a href="employeeDashboard.php?id=<?php echo $employeeID; ?>">← Back</a>
    </div>
  </nav>

  <main class="main-content">
    <div class="content-section active">
      <form id="reportForm">
        <label for="customerID">Select Customer:</label>
        <select name="customerID" id="customerID" required>
          <option value="">-- Choose a Customer --</option>
          <?php while ($row = $customers->fetch_assoc()) {
            echo "<option value='{$row['Customer_ID']}'>{$row['Customer_ID']} - {$row['FirstName']} {$row['LastName']}</option>";
          } ?>
        </select>
        <button type="submit">View Latest Report</button>
      </form>

      <div id="reportResult" style="display: none; margin-top: 30px;">
        <h3>Latest Monthly Report Summary</h3>
        <p><strong>Report ID:</strong> <span id="reportID"></span></p>
        <p><strong>Date:</strong> <span id="reportDate"></span></p>
        <p><strong>Total Spendings:</strong> $<span id="monthlyTotal"></span></p>
      </div>
    </div>
  </main>

  <script>
    const form = document.getElementById('reportForm');
    const reportResult = document.getElementById('reportResult');
    const reportID = document.getElementById('reportID');
    const reportDate = document.getElementById('reportDate');
    const monthlyTotal = document.getElementById('monthlyTotal');

    form.addEventListener('submit', function(e) {
      e.preventDefault();

      const formData = new FormData(form);

      fetch('../backend/updateEmployeeMonthlyReport.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          reportID.textContent = data.reportID;
          reportDate.textContent = `${data.day}-${data.month}-${data.year}`;
          monthlyTotal.textContent = data.total;
          reportResult.style.display = 'block';
        } else {
          reportResult.style.display = 'block';
          reportID.textContent = "-";
          reportDate.textContent = "No report found.";
          monthlyTotal.textContent = "0.00";
        }
      })
      .catch(err => {
        console.error('Error fetching report:', err);
        reportResult.style.display = 'none';
      });
    });
  </script>
</body>
</html>
