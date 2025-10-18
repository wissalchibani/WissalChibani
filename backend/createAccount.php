<?php
include 'connect.php';

//Gettings values entered by the customer
$id = $_POST['id'];
$fname = $_POST['fname'];
$lname = $_POST['lname'];
$email = $_POST['email'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$username = $_POST['username'];
$password = $_POST['password'];  
$confirm = $_POST['confirm_password'];
$role = $_POST['role'];

// Password check
if ($password !== $confirm) {
    exit();
}

// Check if the ID already exists
$checkQuery = "SELECT * 
               FROM PERSON 
               WHERE ID = '$id'";
$data = $conn->query($checkQuery);

if ($data && $data->num_rows > 0) {
    exit("ID already exists.");
}

// Query to insert data into person table
$insertPerson = "INSERT INTO PERSON (ID, FirstName, LastName, Email, Address, PhoneNumber)
                 VALUES ('$id', '$fname', '$lname', '$email', '$address', '$phone')";

// First insert into PERSON before referencing it in other tables
if (!$conn->query($insertPerson)) {
    exit("Failed to insert into PERSON: " . $conn->error);
}

// checks if the user is a customer (sleected customer on create account page)
if ($role === 'customer') {
    //inserts login info into customer table
    $insertCustomer = "INSERT INTO CUSTOMER (Customer_ID, Customer_Username, Customer_Password)
                       VALUES ('$id', '$username', '$password')";  

    if ($conn->query($insertCustomer) === TRUE) {
        $accountID = $id; 
//Setting initial balance
        $initialBalance = 100.00;
//Query to insert data into account, checking and savings table
        $insertAccount = "INSERT INTO ACCOUNT (Account_ID, Customer_ID, Balance)
                          VALUES ('$accountID', '$id', $initialBalance)";
        $insertCheckings = "INSERT INTO CHECKINGS (Account_ID, Customer_ID, Overdraft_Limit, Balance)
                            VALUES ('$accountID', '$id', 200, $initialBalance)";
        $insertSavings = "INSERT INTO SAVINGS (Account_ID, Customer_ID, Minimum_Balance, Balance, Withdrawal_Limit)
                          VALUES ('$accountID', '$id', 50, $initialBalance, 200)";
//if queries are successfull redirect to login page
        if (
            $conn->query($insertAccount) &&
            $conn->query($insertCheckings) &&
            $conn->query($insertSavings)
        ) {
            header("Location: ../frontend/login.html");
            exit();
        } else {
            exit("Account setup failed: " . $conn->error);
        }
    } else {
        exit("Customer creation failed: " . $conn->error);
    }
//checks if user selects to create account as an employee
} elseif ($role === 'employee') {
    //inserts login info into employee tbale
    $insertEmployee = "INSERT INTO EMPLOYEE (Employee_ID, Employee_Username, Employee_Password, Salary)
                       VALUES ('$id', '$username', '$password', 0)";  

//if queries are sucessful, redirect to login
    if ($conn->query($insertEmployee) === TRUE) {
        header("Location: ../frontend/login.html");
        exit();
    } else {
        exit("Employee creation failed: " . $conn->error);
    }
}
$conn->close();
?>
