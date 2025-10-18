<?php
include 'connect.php';

// Get customer ID from URL
$customerID = $_POST['id'];


// Get all transactions information for customer 
$transacInfo = "SELECT Amount, Type, Date
                FROM TRANSACTION
                WHERE Customer_ID = '$customerID'
                ORDER BY Date DESC";

$data = $conn->query($transacInfo);

// retrieves the information of any rows if there exists any
if ($data && $data->num_rows > 0) {
    while ($row = $data->fetch_assoc()) {
        $amount = number_format($row['Amount'], 2);
        $type = $row['Type'];
        $date = $row['Date'];

//displays information to the customer on their page
        echo "<tr>
                <td>$$amount</td>
                <td>$type</td>
                <td>$date</td>
              </tr>";
    }
} 

$conn->close();
?>
