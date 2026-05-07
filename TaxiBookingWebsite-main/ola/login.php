<?php
include ('db_conn.php');
session_start();
?>

<head>
<title>Login</title>
</head>

<body style="
margin:0;
font-family:Arial;
background:url('img/taxi-bg.jpg');
background-size:cover;
background-position:center;
height:100vh;
">

<!-- overlay for safe soft look -->
<div style="
background:rgba(0,0,0,0.35);
height:100%;
width:100%;
position:fixed;
top:0;
left:0;
"></div>

<!-- login card -->
<div style="
width:400px;
background:#ffffff;
border-radius:10px;
box-shadow:0px 0px 15px rgba(0,0,0,0.4);
padding:30px;
border-top:8px solid #FFD700;
position:absolute;
top:50%;
left:50%;
transform:translate(-50%,-50%);
">

<h1 style="text-align:center;color:#444;margin-bottom:25px;">
🚕 Login to Fast Cars
</h1>

<form method="post" action="login.php">

<table style="width:100%;">

<tr>
<td style="color:#555;">Username</td>
<td>
<input type="text" name="username" maxlength="30"
style="
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:6px;
margin-bottom:10px;
">
</td>
</tr>

<tr>
<td style="color:#555;">Password</td>
<td>
<input type="password" name="password" maxlength="30"
style="
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:6px;
margin-bottom:10px;
">
</td>
</tr>

<tr>
<td></td>
<td>
<button type="submit" name="submit"
style="
width:100%;
padding:12px;
background:#FFD700;
border:none;
border-radius:6px;
font-size:16px;
font-weight:bold;
cursor:pointer;
color:#333;
">
Login
</button>
</td>
</tr>

</table>

</form>

<div style="margin-top:20px;text-align:center;color:#555;">

<b>New Member?</b><br>

<a href="register.php"
style="color:#FFD700;font-weight:bold;text-decoration:none;">
Register Now
</a>

<br><br>

Login as Driver<br>

<a href="driver.php"
style="color:#FFD700;font-weight:bold;text-decoration:none;">
Driver Login
</a>

</div>

</div>

</body>


<?php

if (isset($_POST['submit']))
{

$username = $_POST['username'];
$password = $_POST['password'];

if (empty($password) or empty($username)) {

echo "<p style='text-align:center;color:red;'>Please fill in username and password.</p>";

}

else {

$query = "SELECT * FROM customer WHERE username='$username'";

$result = mysqli_query($conn,$query);

$row = mysqli_fetch_row($result);

if (!$row) {

echo "<p style='text-align:center;color:red;'>User does not exist. Please register.</p>";

}

elseif ($password == $row[5]) {

$_SESSION['cid'] = $row[0];

header("Location:home.php");
exit;

}

else {

echo "<p style='text-align:center;color:red;'>Incorrect password.</p>";

}

mysqli_close($conn);

}

}
?>