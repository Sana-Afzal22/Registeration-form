<?php
session_start();

if(!isset($_SESSION['email']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">

</head>
<body>

<div class="container">

<img src="logo.png" class="logo">

<h1>Welcome</h1>

<div class="info">
<b>
    Email:</b><br>
<?php echo $_SESSION['email']; ?>
</div>

<p >✔ Login Successful
    
</p>

<a href="logout.php" class="btn logout">Logout</a>

</div>
</body>
</html>