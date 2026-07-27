<?php

include("config.php");

$email = $_POST['email'];
$otp = $_POST['otp'];

$sql = "SELECT * FROM users WHERE email='$email' AND otp='$otp'";

$result = $conn->query($sql);

if($result->num_rows > 0)
{
    $update = "UPDATE users SET status='1' WHERE email='$email'";

    if($conn->query($update))
    {
        echo "verified";
    }
}
else
{
    echo "invalid";
}
?>