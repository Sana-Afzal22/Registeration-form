<?php

$host = "sql205.infinityfree.com";
$username = "if0_42455602";
$password = "sf5KrBPddA";
$database = "if0_42455602_registration";

$conn = mysqli_connect($host, $username, $password, $database);

if(!$conn)
{
    die("Connection Failed: " . mysqli_connect_error());
}

?>