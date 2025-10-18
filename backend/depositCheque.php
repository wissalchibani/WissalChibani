<?php
include 'connect.php';

//Get customer ID from URL
$customerID = $_POST['id'];

//get inputs entered by customer
$account = $_POST['depositAccount'];
$amount = floatval($_POST['depositAmount']);
$date = $_POST['depositDate'] ;
$type = 'Deposit';

//check if inputs exists
if (!$customerID || !$account || !$amount || !$date) {
    exit();
}

//Check which account customer wants to deposit in and update balance for that account
if ($account === 'checking') {
    $updateBalance = "UPDATE CHECKINGS
                      SET Balance = Balance + $amount
                      WHERE Customer_ID = '$customerID'";
} elseif ($account === 'savings') {
    $updateBalance = "UPDATE SAVINGS
                      SET Balance = Balance + $amount
                      WHERE Customer_ID = '$customerID'";
} else {
    exit();
}

//Record trasnaction in TRANSACTION database table
$insertTransaction = "INSERT INTO TRANSACTION (Customer_ID, Amount, Type, Date)
                      VALUES ('$customerID', $amount, '$type', '$date')";

// if queries are sucessfull, redirect to sucess page. 
if ($conn->query($updateBalance) && $conn->query($insertTransaction)) {
    header("Location: ../frontend/customerDashboard.php?id=$customerID");
    exit();
} 
$conn->close();
?>
