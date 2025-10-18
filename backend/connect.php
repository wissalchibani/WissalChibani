<?php
// server hosting name and database details
$servername = "localhost"; 
$username = "root";
$password = "";
$database = "BANK";

//conects to database 
$conn = new mysqli($servername, $username, $password, $database);

//checks working connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
