<?php
include 'connect.php';

//Collect inputted data from login page
$id = $_POST['id'];
$username = $_POST['username'];
$password = $_POST['password'];

//Retrieve customer login info that matches the id
$cSql = "SELECT Customer_Username, Customer_Password 
         FROM CUSTOMER 
         WHERE Customer_ID = '$id'";
$cData = $conn->query($cSql);

//Ensure that there exists a customer with that id
if ($cData->num_rows === 1) {
    $customer = $cData->fetch_assoc();

    //If so, check if entered credentials matches the customers ACTUAL credentials
    if ($customer['Customer_Username'] === $username && $customer['Customer_Password'] === $password) {
        header("Location: ../frontend/customerDashboard.php?id=$id");
        exit();
    }
}

//If no customer exists or matches for that id, check for employee
$eSql = "SELECT Employee_Username, Employee_Password 
         FROM EMPLOYEE 
         WHERE Employee_ID = '$id'";
$eData = $conn->query($eSql);

//Check if employee exists
if ($eData->num_rows === 1) {
    $employee = $eData->fetch_assoc();

    //Check if inputted credentials matches ACTUAL credentials
    if ($employee['Employee_Username'] === $username && $employee['Employee_Password'] === $password) {
        header("Location: ../frontend/employeeDashboard.php?id=$id");
        exit();
    }
}

//If no credentials match, user remains on the login page. 
header("Location: ../frontend/login.html");
exit();
$conn->close();
?>