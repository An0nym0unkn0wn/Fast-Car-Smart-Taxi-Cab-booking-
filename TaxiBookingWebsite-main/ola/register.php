<?php 
include ('db_conn.php');
?>

<head>
<title>Registration</title>
</head>

<body style="
margin:0;
font-family:Arial;
background:url('img/taxi-bg.jpg');
background-size:cover;
background-position:center;
height:100vh;
">

<div style="
background:rgba(0,0,0,0.35);
height:100%;
width:100%;
position:fixed;
top:0;
left:0;
"></div>

<div style="
width:420px;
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

<h1 style="text-align:center;color:#444;">🚕 Register to FastCars</h1>

<form action="register.php" method="post">

<p style="text-align:center;color:#555;">
Please fill the fields below to complete your signup
</p>

<table style="width:100%;">

<tr>
<td style="color:#555;">Username</td>
<td>
<input type="text" name="username" maxlength="30"
style="width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;">
</td>
</tr>

<tr>
<td style="color:#555;">Password</td>
<td>
<input 
type="password"
name="password"
required
pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}"
title="Password must contain at least 8 characters, including uppercase, lowercase, number, and special character"
style="width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;">
</td>
</tr>

<tr>
<td style="color:#555;">Confirm Password</td>
<td>
<input 
type="password"
name="confirm_password"
required
style="width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;">
</td>
</tr>
</tr>



<tr>
<td style="color:#555;">Phone Number</td>
<td>
<input 
type="tel"
name="phoneNum"
maxlength="10"
pattern="[0-9]{10}"
oninput="this.value = this.value.replace(/[^0-9]/g,'')"
placeholder="Enter 10 digit number"
style="width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;">
</td>
</tr>

<tr>
<td style="color:#555;">Date Of Birth</td>
<td>
<input type="date" name="dob"
style="width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;">
</td>
</tr>

<tr>
<td></td>
<td>

<button type="reset"
style="
padding:10px 15px;
border:none;
background:#888;
color:white;
border-radius:5px;
cursor:pointer;
margin-right:5px;
">
Reset
</button>

<button type="submit" name="submit"
style="
padding:10px 15px;
border:none;
background:#FFD700;
color:#333;
border-radius:5px;
font-weight:bold;
cursor:pointer;
">
Submit
</button>

</td>
</tr>

</table>

</form>

<div style="margin-top:20px;text-align:center;color:#555;">
<b>Already registered?</b>
<a href="login.php" style="color:#FFD700;font-weight:bold;text-decoration:none;">
Login here
</a>
</div>

</div>

</body>


<?php 

if (isset($_POST['submit'])) 
{
$username = $_POST['username'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];
$phoneNum = $_POST['phoneNum'];
$dob = $_POST['dob'];

if (empty($username)) {
echo "Please fill in your username.<br>";
}

if (empty($password)) {
echo "Please fill in your password.<br>";
}

if ($password != $confirm_password) {
echo "Passwords do not match.<br>";
}

if (!preg_match('/^[0-9]{10}$/', $phoneNum)) {
echo "Phone number must be exactly 10 digits.<br>";
}

if (empty($dob)) {
echo "Please fill in your date of birth.<br>";
}

$query = "INSERT INTO customer (username, password, phoneNum, dob ) VALUES ('$username','$password','$phoneNum','$dob')";
$result= @mysqli_query($conn,$query)
Or die ("<p>Unable to query the table.</p>"."<p>Error code ".mysqli_errno($conn). ": ".mysqli_error($conn). "</p>");

if (mysqli_affected_rows($conn) == 1) {
echo "Thank you. The registration is now complete. You may now <a href='login.php'>Log In</a> here."; 
}

mysqli_close($conn);

}
?>