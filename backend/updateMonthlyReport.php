<?php
include 'connect.php';

//Checks if customer preses "generate report"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

//Collects data from page
    $customerID = $_POST['customerID'];
    $reportDate = $_POST['reportDate'];

    $year = date('Y', strtotime($reportDate));
    $month = date('m', strtotime($reportDate));
    $day = date('d', strtotime($reportDate));

// gets account id of customer
    $accountTable = "SELECT Account_ID 
                     FROM ACCOUNT 
                     WHERE Customer_ID = $customerID";
    $accountInfo = $conn->query($accountTable);

    $accountData = $accountInfo->fetch_assoc();
    $accountID = $accountData['Account_ID'];

//Get all trasnaction of selected month of the customer
    $transactionTable = "SELECT Amount, Type, Date
                         FROM TRANSACTION
                         WHERE Customer_ID = $customerID AND YEAR(Date) = $year AND MONTH(Date) = $month
                         ORDER BY Date ASC";
    $transactionInfo = $conn->query($transactionTable);
    $transactions = [];
    $spendingsTotal = 0;

// calculates total spendings of the month by adding all withdrawls
    while ($row = $transactionInfo->fetch_assoc()) {
        $transactions[] = $row;
        if ($row['Type'] === 'Withdrawal') {
            $spendingsTotal += floatval($row['Amount']);
        }
    }

//gets the max id already stored in the database
    $maxTable = "SELECT MAX(Report_ID) AS max_id 
                 FROM MONTHLY_REPORT";
    $maxInfo = $conn->query($maxTable);
    $newReportID = 1;
//increments the id by one to generat a NEW id
    if ($maxInfo && $row = $maxInfo->fetch_assoc()) {
        $newReportID = $row['max_id'] + 1;
    }

//Add report id information to table
    $insertTable = "INSERT INTO MONTHLY_REPORT (Report_ID, Account_ID, Customer_ID, Day, Year, Month, Monthly_Total)
                    VALUES ($newReportID, $accountID, $customerID, $day, $year, $month, $spendingsTotal)";
    $conn->query($insertTable);

//displays information to customer
    echo json_encode([
        'transactions' => $transactions,
        'total' => number_format($spendingsTotal, 2),
        'month' => $month,
        'year' => $year
    ]);
}
?>
