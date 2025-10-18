<?php
include 'connect.php';

// get data entered by the employee, and the id from the URL
$loanID = $_POST['loanID'];
$decision = $_POST['decision'];

// check if all data exists
if (!$loanID || !$decision) {
    exit("Missing decision data.");
}

// query for updating status to what the employee entered
$updateQuery = "UPDATE LOANS 
                SET Status = '$decision' 
                WHERE Loan_ID = '$loanID'";

// redirect back to the loan approval. 
if ($conn->query($updateQuery) === TRUE) {
    echo "<h2>Loan status updated to '$decision'.</h2>";
    echo "<a href='../frontend/loansApproval.php?employeeID={$_POST['employeeID']}'>Go Back</a>";
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();
?>