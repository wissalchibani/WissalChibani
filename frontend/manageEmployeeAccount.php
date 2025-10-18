<?php
include '../backend/connect.php';

// get the id of the employee from the dashboard
$employeeID = $_GET['id']; 

// get the info of the employee
$manageEmployeeAccount = "SELECT P.ID, P.FirstName, P.LastName, P.Email, P.Address, P.PhoneNumber, 
                                 E.Employee_Username, E.Employee_Password
                          FROM PERSON AS P JOIN EMPLOYEE AS E ON P.ID = E.Employee_ID
                          WHERE P.ID = '$employeeID'";

// run the query and fetch the data
$result = $conn->query($manageEmployeeAccount);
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
    <a href="employeeDashboard.php?id=<?php echo $data['ID']; ?>">← Back</a>
  </div>
</div>

<form action="../backend/updateEmployeeAccount.php" method="POST">
  <input type="hidden" name="id" value="<?php echo $data['ID']; ?>" />

  <label>First Name</label>
  <input type="text" value="<?php echo $data['FirstName']; ?>" readonly />

  <label>Last Name</label>
  <input type="text" value="<?php echo $data['LastName']; ?>" readonly />

  <label>Email</label>
  <input type="email" name="email" value="<?php echo $data['Email']; ?>" required />

  <label>Address</label>
  <input type="text" name="address" value="<?php echo $data['Address']; ?>" required />

  <label>Phone Number</label>
  <input type="text" name="phone" value="<?php echo $data['PhoneNumber']; ?>" required />

  <label>Username</label>
  <input type="text" name="username" value="<?php echo $data['Employee_Username']; ?>" required />

  <label>Password</label>
  <input type="password" name="password" value="<?php echo $data['Employee_Password']; ?>" required />

  <button type="submit">Save Changes</button>
</form>

</body>
</html>
