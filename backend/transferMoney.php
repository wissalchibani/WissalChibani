<?php
include 'connect.php';

//Retrieve customer id thorugh URL
$customerID = $_POST['id'];

//Retrieve all inputted data by the customer
$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$fromAccount = $_POST['fromAccount']; 
$customer2Email = $_POST['transferEmail'];
$amount = floatval($_POST['transferAmount']);
$date = $_POST['transferDate'];
$typeCustomer1 = 'Withdrawal';
$typeCustomer2 = 'Deposit';

//Check if all inputs exist
if (!$customerID || !$firstName || !$lastName || !$fromAccount || !$customer2Email || !$amount || !$date) {
    exit();
}

//check which account customer would like to transfer money from
$accountTable = "";

if ($fromAccount === 'checking') {
    $accountTable = 'CHECKINGS';
} elseif ($fromAccount === 'savings') {
    $accountTable = 'SAVINGS';
} else {
    exit(); 
}

//get customer sending money balance
$customer1Query = " SELECT A.Account_ID, B.Balance
                    FROM ACCOUNT A
                    JOIN $accountTable B ON A.Account_ID = B.Account_ID AND A.Customer_ID = B.Customer_ID
                    WHERE A.Customer_ID = '$customerID'";
$customer1Info = $conn->query($customer1Query);
if ($customer1Info->num_rows === 0) {
    exit();
}
$customer1Data = $customer1Info->fetch_assoc();
if ($customer1Data['Balance'] < $amount) {
    exit();
}

//get customer recieving money id
$customer2Query = "SELECT C.Customer_ID
                   FROM CUSTOMER C
                   JOIN PERSON P ON C.Customer_ID = P.ID
                   WHERE P.Email = '$customer2Email' AND P.FirstName = '$firstName' AND P.LastName = '$lastName'";
$customer2Info = $conn->query($customer2Query);
if ($customer2Info->num_rows === 0) {
    exit();
}
$customer2ID = $customer2Info->fetch_assoc()['Customer_ID'];

$customer2AccQuery = "SELECT A.Account_ID
                      FROM ACCOUNT A
                      JOIN $accountTable B ON A.Account_ID = B.Account_ID AND A.Customer_ID = B.Customer_ID
                      WHERE A.Customer_ID = '$customer2ID'";
$customer2AccInfo = $conn->query($customer2AccQuery);
if ($customer2AccInfo->num_rows === 0) {
    exit();
}
$customer2AccID = $customer2AccInfo->fetch_assoc()['Account_ID'];
$customer1AccID = $customer1Data['Account_ID'];


//update balance for both customers
$updateCustomer1 = "UPDATE $accountTable 
                    SET Balance = Balance - $amount 
                    WHERE Account_ID = '$customer1AccID' AND Customer_ID = '$customerID'";

$updateCustomer2 = "UPDATE $accountTable 
                    SET Balance = Balance + $amount 
                    WHERE Account_ID = '$customer2AccID' AND Customer_ID = '$customer2ID'";

//save customer trasnactions to transaction table
$recordCustomer1 = "INSERT INTO TRANSACTION (Customer_ID, Amount, Type, Date)
                    VALUES ('$customerID', $amount, '$typeCustomer1', '$date')";
$recordCustomer2 = "INSERT INTO TRANSACTION (Customer_ID, Amount, Type, Date)
                    VALUES ('$customer2ID', $amount, '$typeCustomer2', '$date')";

//record spending records for customer sending the money
$year = date('Y', strtotime($date));
$month = date('m', strtotime($date));
$day = date('d', strtotime($date));
$category = 'Transfers';

$checkSpending = "SELECT * FROM SPENDINGS_RECORDS
                  WHERE Customer_ID = '$customerID' AND Categories = '$category' AND Month = '$month' AND Year = '$year'";
$spendingInfo = $conn->query($checkSpending);

if ($spendingInfo->num_rows > 0) {
    $updateSpending = "UPDATE SPENDINGS_RECORDS
                       SET Spending_Limit = Spending_Limit + $amount
                       WHERE Customer_ID = '$customerID' AND Categories = '$category' AND Month = '$month' AND Year = '$year'";
    $conn->query($updateSpending);
} else {
    $insertSpending = "INSERT INTO SPENDINGS_RECORDS (Customer_ID, Categories, Spending_Limit, Day, Month, Year)
                       VALUES ('$customerID', '$category', $amount, '$day', '$month', '$year')";
    $conn->query($insertSpending);
}

//if queries are sucessfull, redirect to customer dahsbaord
if (
    $conn->query($updateCustomer1) &&
    $conn->query($updateCustomer2) &&
    $conn->query($recordCustomer1) &&
    $conn->query($recordCustomer2)
) {
    header("Location: ../frontend/customerDashboard.php?id=$customerID");
    exit();
} 

$conn->close();
?>
