<?php
//setting variables
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "match_database";


//create connection
$d = new mysqli($servername, $username, $password,
 $dbname);

// Check connection
if ($d->connect_error) {
die("Connection failed: " . $conn->connect_error);
}
?>
