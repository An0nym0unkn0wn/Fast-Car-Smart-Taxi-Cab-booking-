<?php 
include ('db_conn.php');
session_start();

if (isset($_POST['submit'])) {

$dusername = $_POST['dusername'];
$dlicenseno = $_POST['dlicenseno'];

if (empty($dusername) || empty($dlicenseno)) {
$error = "Please fill in all fields.";
}

else {

$query = "SELECT * FROM driver WHERE CONCAT(firstName,' ',lastName)='$dusername'";
$result = mysqli_query($conn,$query);

$row = mysqli_fetch_assoc($result);

if(!$row){
$error = "Driver not found. Please register.";
}

elseif($dlicenseno == $row['dlicenseNo']){

$_SESSION['did']=$row['did'];

header("Location:homeD.php");
exit();

}

else{
$error = "License number incorrect.";
}

}

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Driver Login | FastCars</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
margin:0;
font-family:Segoe UI;
background:linear-gradient(135deg,#FFD700,#f5f5f5);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

/* Login Card */

.loginCard{

width:360px;
padding:30px;

background:rgba(255,255,255,0.8);
backdrop-filter:blur(12px);

border-radius:15px;

box-shadow:0 10px 25px rgba(0,0,0,0.2);

text-align:center;

}

/* Title */

.loginCard h1{

margin-bottom:10px;
color:#333;

}

.loginCard i{

font-size:40px;
color:#FFD700;
margin-bottom:10px;

}

/* Inputs */

.inputBox{

margin-top:15px;
text-align:left;

}

.inputBox label{

font-weight:bold;
font-size:14px;

}

.inputBox input{

width:100%;
padding:10px;

margin-top:5px;

border-radius:6px;

border:1px solid #ccc;

outline:none;

transition:0.2s;

}

.inputBox input:focus{

border-color:#FFD700;
box-shadow:0 0 5px #FFD700;

}

/* Button */

.loginBtn{

width:100%;

padding:12px;

margin-top:20px;

background:#FFD700;

border:none;

border-radius:8px;

font-weight:bold;

cursor:pointer;

transition:0.3s;

}

.loginBtn:hover{

background:#ffcc00;

transform:scale(1.03);

}

/* Links */

.links{

margin-top:15px;
font-size:14px;

}

.links a{

color:#333;
font-weight:bold;
text-decoration:none;

}

.links a:hover{

color:#FFD700;

}

/* Error */

.error{

color:red;
margin-top:10px;

}

</style>

</head>

<body>

<div class="loginCard">

<i class="fa-solid fa-id-card"></i>

<h1>Driver Login</h1>

<form method="post">

<div class="inputBox">

<label>Driver Name</label>

<input type="text" name="dusername" placeholder="Enter Full Name" required>

</div>

<div class="inputBox">

<label>License Number</label>

<input type="text" name="dlicenseno" placeholder="Enter License Number" required>

</div>

<button class="loginBtn" type="submit" name="submit">
Login
</button>

<?php if(isset($error)){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<div class="links">

Login as Customer :
<a href="login.php">Customer Login</a>

</div>

</form>

</div>

</body>

</html>