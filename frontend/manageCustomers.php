<?php
// Connect to the database
include '../backend/connect.php';

// Get the employee ID from the URL 
$employeeID = $_GET['id'];

// If there's no ID, show error and stop the script
if (!$employeeID) {
    echo "<h2>Error: No employee ID provided.</h2>";
    exit();
}

// Get list of customers that this employee is handling
$customerListQuery = "SELECT DISTINCT P.ID, P.FirstName, P.LastName
                      FROM LOANS AS L 
                      JOIN CUSTOMER AS C ON L.Customer_ID = C.Customer_ID 
                      JOIN PERSON AS P ON C.Customer_ID = P.ID
                      WHERE L.Employee_ID = ?";
$stmt = $conn->prepare($customerListQuery);
$stmt->bind_param("i", $employeeID); // Add the employee ID into the query
$stmt->execute();
$customers = $stmt->get_result(); // Get the results

// Check if a customer was selected from the list
$selectedCustomerID = $_POST['selectedCustomer'] ?? null;
$customerDetails = null;

// If a customer was selected, get their full info
if ($selectedCustomerID) {
    $infoQuery = "SELECT P.ID, P.FirstName, P.LastName, P.Email, P.PhoneNumber, P.Address
                  FROM LOANS AS L 
                  JOIN CUSTOMER AS C ON L.Customer_ID = C.Customer_ID 
                  JOIN PERSON AS P ON C.Customer_ID = P.ID
                  WHERE L.Employee_ID = ? AND L.Customer_ID = ?
                  LIMIT 1"; // Only show one matching customer
    $stmt2 = $conn->prepare($infoQuery);
    $stmt2->bind_param("ii", $employeeID, $selectedCustomerID); // Add employee and customer IDs
    $stmt2->execute();
    $customerDetails = $stmt2->get_result()->fetch_assoc(); // Get the customer info
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>View Accounts</title>
  <!-- Link to the CSS file -->
  <link rel="stylesheet" href="styles/manageCustomerAccount.css" />
</head>
<body>
  <!-- Top navigation bar -->
  <nav class="navbar">
    <div class="navbar-left"><span class="logo">SHW BANK</span></div>
    <div class="navbar-center"><h1>View Accounts</h1></div>
    <div class="navbar-right">
      <!-- Link to go back to the employee dashboard -->
      <a href="employeeDashboard.php?id=<?php echo $employeeID; ?>" class="back-btn">← Back</a>
    </div>
  </nav>

  <div class="main-content">
    <!-- Section to show customer list -->
    <div class="customer-list">
      <h2>Select a Customer</h2>
      <form method="POST" id="customerForm">
        <!-- Hidden fields to pass selected customer and employee ID -->
        <input type="hidden" name="selectedCustomer" id="selectedCustomerInput">
        <input type="hidden" name="employeeID" value="<?php echo $employeeID; ?>" />
        <ul>
          <!-- Show all customers in a button list -->
          <?php while ($row = $customers->fetch_assoc()): ?>
            <li>
              <button type="button" onclick="selectCustomer('<?php echo $row['ID']; ?>')">
                <?php echo $row['FirstName'] . ' ' . $row['LastName']; ?>
              </button>
            </li>
          <?php endwhile; ?>
        </ul>
      </form>
    </div>

    <!-- Section to show customer info after one is selected -->
    <?php if ($customerDetails): ?>
      <div class="approval-container">
        <h2>Customer Information</h2>
        <div class="field"><strong>Customer ID:</strong> <?php echo $customerDetails['ID']; ?></div>
        <div class="field"><strong>First Name:</strong> <?php echo $customerDetails['FirstName']; ?></div>
        <div class="field"><strong>Last Name:</strong> <?php echo $customerDetails['LastName']; ?></div>
        <div class="field"><strong>Email:</strong> <?php echo $customerDetails['Email']; ?></div>
        <div class="field"><strong>Phone:</strong> <?php echo $customerDetails['PhoneNumber']; ?></div>
        <div class="field"><strong>Address:</strong> <?php echo $customerDetails['Address']; ?></div>
      </div>
    <?php endif; ?>
  </div>

  <script>
    // When a customer is clicked, save their ID and submit the form
    function selectCustomer(customerID) {
      document.getElementById('selectedCustomerInput').value = customerID;
      document.getElementById('customerForm').submit();
    }
  </script>
</body>
</html>
