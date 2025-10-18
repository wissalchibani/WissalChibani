<?php
include '../backend/connect.php';

$firstName = "Employee";   
$employeeID = "";        

// gets the id of the employee
$employeeID = $_GET['id'];


// if the customerID isn't empty, it will select the customer's first name
if ($employeeID !== '') {
    $welcomeName = "SELECT FirstName 
                    FROM PERSON 
                    WHERE ID = '$employeeID'";
    $result = $conn->query($welcomeName); // will return true if such exists

    // if the result exists then put the result in the row
    if ($result && $row = $result->fetch_assoc()) {
        $firstName = $row['FirstName'];
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Employee Dashboard</title>
  <link rel="stylesheet" href="styles/employeeDashboard.css" />
</head>
<body>
    <nav class="navbar">
        <div class="navbar-left">
          <span class="logo">SHW BANK</span>
        </div>
        <div class="navbar-right">
        <span class="welcome">Welcome, <?php echo htmlspecialchars($firstName); ?></span> 
        <a href="manageEmployeeAccount.php?id=<?php echo $employeeID; ?>">Manage Account</a>
          <a href="index.html">Logout</a>
        </div>
      </nav>      

  <header>
    <h1>Employee Dashboard</h1>
    <p>Manage loans, view transactions and customer accounts, and track reports</p>
  </header>

  <main class="options-container">
    <div class="options">
      <img src="images/customers.jpg" alt="Manage Customers">
      <h3>Customer Accounts</h3>
      <p>View customer accounts securely.</p>
      <a href="manageCustomers.php?id=<?php echo $employeeID; ?>">Manage Customers</a>
    </div>

    

    <div class="options">
      <img src="images/loans.jpg" alt="Loans">
      <h3>Loan Approvals</h3>
      <p>Review and approve loan applications.</p>
      <a href="loansApproval.php?id=<?php echo $employeeID; ?>">Manage Account</a>
    </div>

    <div class="options">
  <img src="images/monthly_report.jpg" alt="Reports">
  <h3>Monthly Reports</h3>
  <p>View monthly customer account reports.</p>
  <a href="employeeMonthlyReport.php?id=<?php echo $employeeID; ?>">Customer Monthly Report</a>    </div>
  </main>
</body>
</html>
