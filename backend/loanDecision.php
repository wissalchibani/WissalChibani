<?php
include 'connect.php';

$loanID = $_POST['loanID'];
$employeeID = $_POST['employeeID'];
$decision = $_POST['decision'];

if (!$loanID || !$employeeID || !$decision) {
    exit("Missing required fields.");
}

// ensuring value types are as they should be
$loanID = (int) $loanID;
$employeeID = (int) $employeeID;
$decision = $conn->real_escape_string($decision);

// Manually build the SQL string with quoted string value
$updateQuery = "UPDATE LOANS 
                SET Status = '$decision' 
                WHERE Loan_ID = $loanID AND Employee_ID = $employeeID";

if ($conn->query($updateQuery) === TRUE) {
    header("Location: ../frontend/loansApproval.php?id=$employeeID");
    exit();
} else {
    echo "Error updating loan status: " . $conn->error;
}

$conn->close();
?>
