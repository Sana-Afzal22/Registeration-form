<!DOCTYPE html>
<html>
<head>
    <title>OTP Verification</title>

    <link rel="stylesheet" href="verify.css">

    <script src="jquery-4.0.0.min.js"></script>

</head>

<body>

<div class="container">

<div class="header">

<img src="logo.png" class=" University logo">

<h2>Verify Your Account</h2>

</div>

<form id="otpForm">

<input type="email" name="email" placeholder="Enter Email">

<input type="text" name="otp" placeholder="Enter OTP">

<button type="submit">Verify</button>

</form>

<div id="result"></div>

</div>

<script>

$(document).ready(function(){

$("#otpForm").submit(function(e){

e.preventDefault();

$.ajax({

url:"verify_process.php",

type:"POST",

data:$("#otpForm").serialize(),

success:function(response){

response=response.trim();

if(response=="verified")
{
alert("Account Verified Successfully!");

window.location="login.php";
}
else
{
$("#result").html("Invalid OTP");
}

}

});

});

});

</script>

</body>
</html>





fulnwzpoxhttkstz