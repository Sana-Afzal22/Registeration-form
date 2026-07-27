<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
    <script src="jquery-4.0.0.min.js"></script>
</head>
<body>
<div class="container">

<div class="header">

<img src="logo.png" class=" University logo">

<h2>Login</h2>
</div>

<form id="loginForm">

    <input type="email" name="email" placeholder="Enter Email"><br><br>

    <input type="password" name="password" placeholder="Enter Password"><br><br>

    <input type="submit" value="submit">

</form>

<div id="result"></div>

<script>

$(document).ready(function(){

    $("#loginForm").submit(function(e){

        e.preventDefault();

        $.ajax({

            url:"login_process.php",

            type:"POST",

            data:$("#loginForm").serialize(),

           success:function(response){

    response = response.trim();

    if(response == "success")
    {
        window.location = "dashboard.php";
    }
    else if(response == "email_not_found")
    {
        alert("Email does not exist!");
    }
    else if(response == "wrong_password")
    {
        alert("Incorrect Password!");
    }
    else if(response == "not_verified")
    {
        alert("Please verify your account first. Check your email for the OTP.");
    }
}
        });

    });

});

</script>

</body>
</html>