<?php
// Connect to the database
include 'connect.php';

// Get form values
$customerID = $_POST['id'];
$loanAmount = floatval($_POST['Amount']);
$duration = $_POST['Duration'];
$status = 'Pending';  
$employeeID = null;  

// Check if any required field is missing
if (!$customerID || !$loanAmount || !$duration) {
    exit('Missing required fields.');
}

// Check if the customer exists in the database
$checkCustomer = "SELECT * 
                  FROM CUSTOMER 
                  WHERE Customer_ID = $customerID";
$customerResult = $conn->query($checkCustomer);

// If customer not found, show error
if ($customerResult->num_rows === 0) {
    exit("Error: Customer ID $customerID does not exist in the CUSTOMER table.");
}

// Pick one random employee to assign the loan
$employeeQuery = "SELECT Employee_ID 
                  FROM EMPLOYEE 
                  ORDER BY RAND() LIMIT 1";
$employeeResult = $conn->query($employeeQuery);
if ($employeeResult && $row = $employeeResult->fetch_assoc()) {
    $employeeID = $row['Employee_ID'];
}

// Insert the loan into the LOANS table (insecure version)
$insertLoan = "INSERT INTO LOANS (Customer_ID, Employee_ID, Amount, Duration, Status)
               VALUES ($customerID, $employeeID, $loanAmount, $duration, '$status')";

// If insert is successful, go to loans page
if ($conn->query($insertLoan) === TRUE) {
    header("Location: ../frontend/loans.php?id=$customerID");
    exit();
} else {
    // If insert fails, show error
    echo "Failed to submit loan application. Error: " . $conn->error;
}

// Close connection
$conn->close();
?>
