<?php 
$servername = "localhost"; // server name or IP address
$username = "root"; // MySQL username
$password =""; //MySQL password
$dbname = "client";  //Database name 

// create connection 
$conn = mysqli_connect($servername, $username, $password, $dbname);


//check connection
if(!$conn) {
    die("Connection failed:" . mysqli_connect_error());
}


?>