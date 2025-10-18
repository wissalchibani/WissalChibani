<?php
include '../backend/connect.php';

$id = $_POST['id'];
$email = $_POST['email'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$username = $_POST['username'];
$password = $_POST['password'];

//update PERSON table
$updatePerson = "UPDATE PERSON 
                 SET Email = '$email', Address = '$address', PhoneNumber = '$phone'
                 WHERE ID = '$id'";

//update CUSTOMER table
$updateCustomer = "UPDATE CUSTOMER 
                   SET Customer_Username = '$username', Customer_Password = '$password' 
                   WHERE Customer_ID = '$id'";

// if both queries exists then update is successful
if ($conn->query($updatePerson) && $conn->query($updateCustomer)) {
    header("Location: ../frontend/customerDashboard.php?id=$id");
    exit();
}

$conn->close();
?>
