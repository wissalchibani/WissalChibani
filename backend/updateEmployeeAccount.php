<?php
include 'connect.php';

// Collect the submitted form data
$id = $_POST['id'];
$email = $_POST['email'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$username = $_POST['username'];
$password = $_POST['password'];

// Update PERSON table
$updatePerson = "UPDATE PERSON 
                 SET Email = '$email', Address = '$address', PhoneNumber = '$phone'
                 WHERE ID = '$id'";

// Update EMPLOYEE table
$updateEmployee = "UPDATE EMPLOYEE 
                   SET Employee_Username = '$username', Employee_Password = '$password'
                   WHERE Employee_ID = '$id'";

// If both succeed, go back to dashboard
if ($conn->query($updatePerson) && $conn->query($updateEmployee)) {
    header("Location: ../frontend/employeeDashboard.php?id=$id");
    exit();
}

$conn->close();
?>
