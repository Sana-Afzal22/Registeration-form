<?php
session_start();
include("config.php");

$email = $_POST['email'];
$password = $_POST['password'];

// Pehle email check karo
$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);

if($result->num_rows > 0)
{
    $row = $result->fetch_assoc();

    // Password check
    if($row['password'] != $password)
    {
        echo "wrong_password";
    }
    // OTP verification check
    elseif($row['status'] == 0)
    {
        echo "not_verified";
    }
    // Login successful
    else
    {
        $_SESSION['email'] = $email;
        echo "success";
    }
}
else
{
    echo "email_not_found";
}
?>