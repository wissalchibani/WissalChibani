<?php
include '../backend/connect.php';

// get the id of the customer in the dashboard
$customerID = $_GET['id']; 

// get the info of the customer
$manageCustomerAccount = "SELECT P.ID, P.FirstName, P.LastName, P.Email, P.Address, P.PhoneNumber, C.Customer_Username, C.Customer_Password
                          FROM PERSON AS P JOIN CUSTOMER AS C ON P.ID = C.Customer_ID
                          WHERE ID = '$customerID'";

// checks if such query exists
$result = $conn->query($manageCustomerAccount);
$data = $result->fetch_assoc();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Account</title>
  <link rel="stylesheet" href="styles/manageCustomerAccount.css">
</head>
<body>

<div class="navbar">
  <div class="logo">SHW Bank</div>
  <div class="navbar-center">
    <h1>Manage Account</h1>
  </div>
  <div class="navbar-right">
    <a href="customerDashboard.php?id=<?php echo $data['ID']; ?>">← Back</a>
  </div>
</div>

<form action="../backend/updateCustomerAccount.php" method="POST">
  <input type="hidden" name="id" value="<?php echo $data['ID']; ?>" />

  <div class="form-row">
    <div class="form-group">
      <label>First Name</label>
      <input type="text" name="fname" value="<?php echo $data['FirstName']; ?>" readonly />
    </div>
    <div class="form-group">
      <label>Last Name</label>
      <input type="text" name="lname" value="<?php echo $data['LastName']; ?>" readonly />
    </div>
  </div>

  <label>Email</label>
  <input type="email" name="email" value="<?php echo $data['Email']; ?>" required />

  <label>Address</label>
  <input type="text" name="address" value="<?php echo $data['Address']; ?>" required />

  <label>Phone Number</label>
  <input type="text" name="phone" value="<?php echo $data['PhoneNumber']; ?>" required />

  <label>Username</label>
  <input type="text" name="username" value="<?php echo $data['Customer_Username']; ?>" required />

  <label>Password</label>
  <input type="password" name="password" value="<?php echo $data['Customer_Password']; ?>" required />

  <button type="submit">Save Changes</button>
</form>

</body>
</html>
