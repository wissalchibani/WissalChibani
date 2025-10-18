<?php
include 'connect.php';

//gets customer ID inputted by the employee
$customerID = $_POST['customerID'];

// gets the latest data aboyt the customers moenhtly report
$data = "SELECT Report_ID, Day, Month, Year, Monthly_Total
          FROM MONTHLY_REPORT
          WHERE Customer_ID = '$customerID'
          ORDER BY Year DESC, Month DESC, Day DESC
          LIMIT 1";
$info = $conn->query($data);

//Checks if there exisst a monthly report
if ($info && $info->num_rows === 1) {
    $row = $info->fetch_assoc();

//displays info to the employee
    echo json_encode([
        'success' => true,
        'reportID' => $row['Report_ID'],
        'day' => $row['Day'],
        'month' => $row['Month'],
        'year' => $row['Year'],
        'total' => number_format($row['Monthly_Total'], 2)
    ]);
} 
$conn->close();
?>
