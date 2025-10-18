<?php
include 'connect.php';

// Get customer ID from URL
$customerID = $_POST['id'];

// gets all loan infromation for the customer that matches the customer ID
$loansinfo = "SELECT Loan_ID, Amount, Duration, Status
             FROM LOANS
             WHERE Customer_ID = '$customerID'
             ORDER BY Loan_ID DESC";
$data = $conn->query($loansinfo);

//Checks if the data retrieved has more than 0 rows then retirve each piece of information
if ($data && $data->num_rows > 0) {
    while ($info = $data->fetch_assoc()) {
        $amount = number_format($info['Amount'], 2);
        $duration = $info['Duration'] . ' months';
        $status = $info['Status'];

//Present information on customers page
        echo "<tr>
                <td>Personal Loan</td>
                <td>$$amount</td>
                <td>$duration</td>
                <td>$status</td>
              </tr>";
    }
} 

$conn->close();
?>
