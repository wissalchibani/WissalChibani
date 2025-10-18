<?php
include '../backend/connect.php';

$firstName = "Customer";   
$customerID = "";          
$checkingsBalance = 0.00;
$savingsBalance = 0.00;
$currentBadge = "No Badge";

// checks if it exists, it isn't null and gets the id of the customer
$customerID = $_GET['id'];


// if the customerID isn't empty, it will select the customer's first name
if ($customerID !== '') {
    $welcomeName = "SELECT FirstName 
                    FROM PERSON 
                    WHERE ID = '$customerID'";
    $result = $conn->query($welcomeName); // will return true if such exists

    // if the result exists then put the result in the row
    if ($result && $row = $result->fetch_assoc()) {
        $firstName = $row['FirstName'];
    }

     // get checkings balance
     $checkingsQuery = "SELECT Balance 
                        FROM CHECKINGS 
                        WHERE Customer_ID = '$customerID'";
     $checkingsResult = $conn->query($checkingsQuery);
     // if the result exists then put the result in row
     if ($checkingsResult && $row = $checkingsResult->fetch_assoc()) {
         $checkingsBalance = $row['Balance'];
     }
 
     // get savings balance
     $savingsQuery = "SELECT Balance 
                      FROM SAVINGS 
                      WHERE Customer_ID = '$customerID'";
     $savingsResult = $conn->query($savingsQuery);
     if ($savingsResult && $row = $savingsResult->fetch_assoc()) {
        // store the result of the Balance inside savings balance
         $savingsBalance = $row['Balance'];
     }
}


// gets the current year and month
$year = date('Y');
$month = date('m');

// aggregate function to calculate total spendings, CHANGE SPENDING LIMIT TO SPENDING AMOUNT
$badge = "SELECT SUM(Spending_Limit) AS Spending_Total
               FROM SPENDINGS_RECORDS
               WHERE Customer_ID = '$customerID' AND Year = $year AND Month = $month";

// checks to see if the query exists
$badgeResult = $conn->query($badge);

// if it exists then put result in row and make the criteria logic match up
if ($badgeResult && $row = $badgeResult->fetch_assoc()) {
    $totalSpending = $row['Spending_Total'];

    if ($totalSpending >= 2500) {
        $currentBadge = "Bronze";
    } elseif ($totalSpending >= 1750) {
        $currentBadge = "Gold";
    } elseif ($totalSpending >= 1000) {
        $currentBadge = "Silver";
    } elseif ($totalSpending >= 650) {
        $currentBadge = "Platinum";
    } elseif ($totalSpending <= 250) {
        $currentBadge = "Diamond";
    }

    // if the current badge is not empty
    if ($currentBadge !== "No Badge") {
      $badgeName = "$currentBadge Member for $customerID"; // gets unique for every customer
      $dateAwarded = date('Y-m-d'); 

      // check if the customer already has a badge record in the BADGES table
      $checkBadge = "SELECT * 
                     FROM BADGES 
                     WHERE Customer_ID = '$customerID'";
      $results = $conn->query($checkBadge);
      // if the query for badge exists then update it accordingly
      if ($results && $results->num_rows === 1) {
        $updateBadge = "UPDATE BADGES 
                        SET Badge_Name = '$badgeName', Criteria = 'Awarded', Date_Awarded = '$dateAwarded', Tier = '$currentBadge' 
                        WHERE Customer_ID = '$customerID'";
        $conn->query($updateBadge);
    } else { 
        // if it doesn't then give the customer a badge
        $insertBadge = "INSERT INTO BADGES (Badge_Name, Customer_ID, Criteria, Date_Awarded, Tier)
                        VALUES ('$badgeName', '$customerID', 'Awarded', '$dateAwarded', '$currentBadge')";
        $conn->query($insertBadge);
    }
  }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="styles/customerDashboard.css" />
  </head>
  <body>
  <nav class="navbar">
    <div class="navbar-left">
      <span class="logo">SHW BANK</span>
    </div>
    <div class="navbar-right">
      <span class="welcome">Welcome, <?php echo htmlspecialchars($firstName); ?></span> 
      <a href="manageCustomerAccount.php?id=<?php echo $customerID;?>">Manage Account</a>
      <a href="monthlyReport.php?id=<?php echo $customerID;?>">Monthly Report</a>
      <a href="index.html">Logout</a>
    </div>
  </nav>

  <header>
    <h1>Customer Dashboard</h1>
    <p>
      Access your account, make transactions, track your spendings, and view your badges!
    </p>
  </header>
    </header>

    <section class="balance-section">
      <h2>Current Balance</h2>
      <div class="balance-types">
        <div class="balance-type checkings">
          <h3>Checkings</h3>
          <p class="balance-amount">$<?php echo number_format($checkingsBalance, 2);?></p>
        </div>
        <div class="balance-type savings">
          <h3>Savings</h3>
          <p class="balance-amount">$<?php echo number_format($savingsBalance, 2);?></p>
        </div>
      </div>
    </section>

    <section class="badge-section">
      <h2>Current Badge</h2>
      <div class="badge-display">
        <!-- put the image and update everytime, defined the variables above-->
        <?php
        $badgeImage = "";
        if ($currentBadge === "Bronze") {
          $badgeImage = "images/bronzeBadge.png";
      } elseif ($currentBadge === "Silver") {
          $badgeImage = "images/silverBadge.png";
      } elseif ($currentBadge === "Gold") {
          $badgeImage = "images/goldBadge.png";
      } elseif ($currentBadge === "Platinum") {
          $badgeImage = "images/platinumBadge.png";
      } elseif ($currentBadge === "Diamond") {
          $badgeImage = "images/diamondBadge.png";
      }
      ?>
        <img src="<?php echo $badgeImage; ?>" alt="<?php echo $currentBadge; ?> Badge" class="badge-icon" />
        <!-- 5 levels, bronze, silver, gold, platinum-->
      </div>
    </section>

    <main class="options-container">
      <div class="options">
        <img src="images/transactions.jpg" alt="Transactions" />
        <h3>Transactions</h3>
        <p>Deposit or withdraw money safely!</p>
        <a href="payments.php?id=<?php echo $customerID; ?>">Make Transactions</a>
      </div>

      <div class="options">
        <img src="images/loans.jpg" alt="Loans" />
        <h3>Loans</h3>
        <p>Apply for loans and view your status!</p>
        <a href="loans.php?id=<?php echo $customerID; ?>">View Loans</a>
      </div>

      <div class="options">
        <img src="images/history.jpg" alt="History" />
        <h3>History</h3>
        <p>Track your bank history!</p>
        <a href="accountHistory.php?id=<?php echo $customerID; ?>">View History</a>
      </div>

      <div class="options">
        <img src="images/badges.jpg" alt="Badges" />
        <h3>Badges</h3>
        <p>View the criteria needed for badges! Collect them all!</p>
        <!-- had to force it to the actual file path for it to work-->
        <a href="/cpsc471project/frontend/badges.php?id=<?php echo $customerID; ?>">View badges</a>
      </div>
    </main>
  </body>
</html>
