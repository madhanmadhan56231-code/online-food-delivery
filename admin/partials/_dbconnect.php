<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "OPD";
$port = 3307;
$conn = mysqli_connect($server, $username, $password, $database);
if (!$conn){
    die("Error". mysqli_connect_error());
}

?>
