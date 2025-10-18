<?php
include '../backend/connect.php';

// get employee ID from URL
$employeeID = $_GET['id'];

// If no employee ID is found, show error and stop
if (!$employeeID) {
    echo "<h2>Error: No employee ID provided.</h2>";
    exit();
}

// get customers assigned to this employee
$customerListQuery = "SELECT DISTINCT P.ID, P.FirstName, P.LastName
                      FROM LOANS AS L 
                      JOIN CUSTOMER AS C ON L.Customer_ID = C.Customer_ID 
                      JOIN PERSON AS P ON C.Customer_ID = P.ID
                      WHERE L.Employee_ID = $employeeID";
$customers = $conn->query($customerListQuery);

// Get selected customer form
$selectedCustomerID = $_POST['selectedCustomer'] ?? null;
$loanDetails = null;

// present selected customers loan application
if ($selectedCustomerID) {
    $loanQuery = "SELECT L.Loan_ID, L.Amount, L.Duration, L.Status, P.ID, P.FirstName, P.LastName, P.Email, P.PhoneNumber, P.Address
                  FROM LOANS AS L 
                  JOIN CUSTOMER AS C ON L.Customer_ID = C.Customer_ID 
                  JOIN PERSON AS P ON C.Customer_ID = P.ID
                  WHERE L.Employee_ID = $employeeID AND L.Customer_ID = $selectedCustomerID";
    $loanDetailsResult = $conn->query($loanQuery);
    $loanDetails = $loanDetailsResult->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Loan Approvals</title>
  <link rel="stylesheet" href="styles/loansapproval.css" />
</head>
<body>
  <!-- top bar layout -->
  <nav class="navbar">
    <div class="navbar-left"><span class="logo">SHW BANK</span></div>
    <div class="navbar-center"><h1>Loan Approvals</h1></div>
    <div class="navbar-right">
      <!-- Back option -->
      <a href="employeeDashboard.php?id=<?php echo $employeeID; ?>" class="back-btn">← Back</a>
    </div>
  </nav>

  <div class="main-content">
    <!-- select customer layout -->
    <form method="POST" class="dropdown-form">
      <label for="selectedCustomer">Select a customer:</label>
      <select name="selectedCustomer" id="selectedCustomer" required>
        <option value="">-- Select --</option>
        <?php while ($row = $customers->fetch_assoc()): ?>
          <option value="<?php echo $row['ID']; ?>" <?php if ($row['ID'] == $selectedCustomerID) echo 'selected'; ?>>
            <?php echo $row['FirstName'] . " " . $row['LastName'] . " (ID: {$row['ID']})"; ?>
          </option>
        <?php endwhile; ?>
      </select>
      <input type="hidden" name="employeeID" value="<?php echo $employeeID; ?>" />
      <button type="submit">View Application</button>
    </form>

    <!-- display customer info-->
    <?php if ($loanDetails): ?>
      <div class="approval-container">
        <h2>Customer Loan Application</h2>
        <div class="application-summary">
          <div class="field"><strong>Customer ID:</strong> <?php echo $loanDetails['ID']; ?></div>
          <div class="field"><strong>First Name:</strong> <?php echo $loanDetails['FirstName']; ?></div>
          <div class="field"><strong>Last Name:</strong> <?php echo $loanDetails['LastName']; ?></div>
          <div class="field"><strong>Email:</strong> <?php echo $loanDetails['Email']; ?></div>
          <div class="field"><strong>Phone:</strong> <?php echo $loanDetails['PhoneNumber']; ?></div>
          <div class="field"><strong>Address:</strong> <?php echo $loanDetails['Address']; ?></div>
          <div class="field"><strong>Loan Amount:</strong> $<?php echo number_format($loanDetails['Amount'], 2); ?></div>
          <div class="field"><strong>Duration:</strong> <?php echo $loanDetails['Duration']; ?> months</div>
          <div class="field"><strong>Status:</strong> <?php echo $loanDetails['Status']; ?></div>
        </div>

        <!-- if loan is pending, show approve/reject options -->
        <?php if ($loanDetails['Status'] === 'Pending'): ?>
        <form class="decision-form" action="../backend/loanDecision.php" method="POST">
          <input type="hidden" name="loanID" value="<?php echo $loanDetails['Loan_ID']; ?>" />
          <input type="hidden" name="employeeID" value="<?php echo $employeeID; ?>" />
          <label for="decision">Loan Decision:</label>
          <select name="decision" required>
            <option value="">Select</option>
            <option value="Approved">Approve</option>
            <option value="Rejected">Reject</option>
          </select>
          <button type="submit">Submit Decision</button>
        </form>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
