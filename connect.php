<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$server   = "sql112.infinityfree.com";      // From InfinityFree panel
$username = "if0_40351921";                 // Your MySQL username
$password = "24cseaiml067";                 // Your MySQL password
$database = "if0_40351921_attendance_db";   // Your database name

$conn = mysqli_connect($server, $username, $password, $database);

if(!$conn){
    die("⚠️ Connection failed: " . mysqli_connect_error());
}
?>
