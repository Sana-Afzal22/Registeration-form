<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

include("config.php");

// Form Data
$name = trim($_POST['applicant_name'] ?? "");
$father = trim($_POST['father_name'] ?? "");
$cnic = trim($_POST['cnic'] ?? "");
$email = trim($_POST['email'] ?? "");
$dob = trim($_POST['dob'] ?? "");
$address = trim($_POST['address'] ?? "");
$department = trim($_POST['department'] ?? "");
$gender = trim($_POST['gender'] ?? "");
$password = trim($_POST['password'] ?? "");

// Validation
if(
    empty($name) ||
    empty($father) ||
    empty($cnic) ||
    empty($email) ||
    empty($dob) ||
    empty($address) ||
    empty($department) ||
    empty($gender) ||
    empty($password)
)
{
    echo "Please fill all fields.";
    exit();
}

// CNIC Validation
if(!preg_match("/^[0-9]{13}$/", $cnic))
{
    echo "CNIC must be exactly 13 digits.";
    exit();
}

// Email Validation
if(!filter_var($email, FILTER_VALIDATE_EMAIL))
{
    echo "Invalid Email Address.";
    exit();
}

// Password Validation
if(strlen($password) < 6)
{
    echo "Password must be at least 6 characters.";
    exit();
}

// Check Duplicate Email
$check = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($check);



// OTP
$otp = rand(100000,999999);
$status = 0;

// Insert Data
$sql = "INSERT INTO users
(applicant_name,father_name,cnic,email,dob,address,department,gender,password,otp,status)
VALUES
('$name','$father','$cnic','$email','$dob','$address','$department','$gender','$password','$otp','$status')";

if($conn->query($sql))
{

    $mail = new PHPMailer(true);

    try{

        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;

        $mail->Username = "raihassanaliraihassanali116@gmail.com";

        $mail->Password = "fulnwzpoxhttkstz";

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

        $mail->Port = 587;

        // Sender
        $mail->setFrom("raihassanaliraihassanali116@gmail.com","Registration System");

        // Receiver
        $mail->addAddress($email);

        // Email
        $mail->isHTML(true);

        $mail->Subject = "Registration Successful";

        $mail->Body = "
        <h2>Registration Successful</h2>

        <p>Dear <b>$name</b>,</p>

        <p>Your account has been created successfully.</p>

        <p>Your OTP is:</p>

        <h1 style='color:blue;'>$otp</h1>

        <p>Please enter this OTP to verify your account.</p>
        ";

        $mail->send();

        echo "success";

    }
    catch(Exception $e)
    {
        echo "Email could not be sent.";
    }

}
else
{
    echo "Database Error : ".$conn->error;
}

$conn->close();

?>