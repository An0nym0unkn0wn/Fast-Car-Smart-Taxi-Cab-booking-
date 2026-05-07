<?php

$conn = mysqli_connect("localhost","root","");

mysqli_query($conn,"CREATE DATABASE IF NOT EXISTS fastcars");
mysqli_select_db($conn,"fastcars");

mysqli_query($conn,"CREATE TABLE IF NOT EXISTS bookings(
id INT AUTO_INCREMENT PRIMARY KEY,
pickup VARCHAR(255),
drop_location VARCHAR(255),
vehicle VARCHAR(50),
passengers INT,
distance_km FLOAT,
fare INT,
payment VARCHAR(50),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

if(isset($_POST['book'])){

$pickup=$_POST['pickup'];
$drop=$_POST['drop'];
$vehicle=$_POST['vehicle'];
$passengers=$_POST['passengers'];
$distance=$_POST['distance'];
$fare=$_POST['fare'];
$payment=$_POST['payment'];

mysqli_query($conn,"INSERT INTO bookings(pickup,drop_location,vehicle,passengers,distance_km,fare,payment)
VALUES('$pickup','$drop','$vehicle','$passengers','$distance','$fare','$payment')");

echo "<script>alert('Ride Booked Successfully 🚕')</script>";

}

?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport" content="width=device-width, initial-scale=1">
<title>FastCars Ride Booking</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<style>

body{
margin:0;
font-family:Segoe UI;
background:#f5f5f5;
}

.container{
display:flex;
height:100vh;
}

.mapArea{
flex:1.3;
position:relative;
padding:15px;
}

#map{
height:100%;
border-radius:15px;
}

.searchBox{
position:absolute;
top:20px;
left:20px;
width:280px;
padding:15px;
background:rgba(255,255,255,0.85);
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
z-index:999;
box-sizing:border-box;
}

.searchBox input{
width:100%;
padding:10px;
margin-bottom:10px;
border-radius:6px;
border:1px solid #ccc;
box-sizing:border-box;
font-size:14px;
}

.searchBox button{
width:100%;
padding:10px;
border:none;
background:#FFD700;
border-radius:6px;
cursor:pointer;
font-weight:bold;
box-sizing:border-box;
}
.vehiclePanel{
flex:1;
padding:20px;
background:#eee;
overflow:auto;
}

.vehicleGrid{
display:grid;
grid-template-columns:repeat(2,1fr);
gap:15px;
}

.vehicleCard{
background:white;
border-radius:15px;
padding:15px;
text-align:center;
cursor:pointer;
transition:.3s;
}

.vehicleCard:hover{
transform:translateY(-5px) scale(1.03);
}

.vehicleCard img{
width:70px;
}

.vehicleInfo{
display:flex;
justify-content:center;
gap:10px;
font-size:13px;
margin-top:6px;
color:#555;
}

.selected{
border:2px solid #FFD700;
box-shadow:0 0 10px #FFD700;
}

.summary{
width:300px;
background:#f0f0f0;
padding:20px;
}

.total{
font-size:24px;
font-weight:bold;
margin-top:10px;
}

.passengerBox{
display:flex;
align-items:center;
gap:10px;
margin-top:10px;
}

.passengerBox button{
width:30px;
height:30px;
border:none;
background:#FFD700;
border-radius:50%;
cursor:pointer;
font-weight:bold;
}

.paymentBox{
display:flex;
gap:10px;
margin-top:10px;
}

.payCard{
flex:1;
background:white;
border-radius:12px;
padding:10px;
text-align:center;
cursor:pointer;
transition:.3s;
border:2px solid transparent;
}

.payCard input{
display:none;
}

.payCard input:checked + i{
color:#FFD700;
}

.bookBtn{
width:100%;
padding:12px;
background:#FFD700;
border:none;
border-radius:8px;
cursor:pointer;
font-weight:bold;
margin-top:20px;
}

.leaflet-bottom.leaflet-right{
margin-bottom:20px;
margin-right:20px;
}
</style>

</head>

<body>

<form method="POST">

<div class="container">

<div class="mapArea">

<div id="map"></div>

<div class="searchBox">

<input id="pickup" name="pickup" placeholder="Pickup location" required>

<input id="drop" name="drop" placeholder="Drop location" required>

<button type="button" onclick="calcRoute()">Show Route</button>

</div>

</div>

<div class="vehiclePanel">

<h2>Select Ride</h2>

<div class="vehicleGrid">

<div class="vehicleCard"
onclick="selectVehicle(this,'Car Go',3,12)">
<img src="https://cdn-icons-png.flaticon.com/512/743/743131.png">
<h4>Car Go</h4>
<div class="vehicleInfo">
<span><i class="fa fa-user"></i>3</span>
<span>AC</span>
<span>⭐4.5</span>
</div>
</div>

<div class="vehicleCard"
onclick="selectVehicle(this,'Premium',4,18)">
<img src="https://cdn-icons-png.flaticon.com/512/741/741407.png">
<h4>Premium</h4>
<div class="vehicleInfo">
<span><i class="fa fa-user"></i>4</span>
<span>AC</span>
<span>⭐4.7</span>
</div>
</div>

<div class="vehicleCard"
onclick="selectVehicle(this,'Luxury',5,25)">
<img src="https://cdn-icons-png.flaticon.com/512/5811/5811661.png">
<h4>Luxury</h4>
<div class="vehicleInfo">
<span><i class="fa fa-user"></i>5</span>
<span>AC</span>
<span>⭐4.9</span>
</div>
</div>

<div class="vehicleCard"
onclick="selectVehicle(this,'Auto',3,9)">
<img src="https://cdn-icons-png.flaticon.com/512/2972/2972185.png">
<h4>Auto</h4>
<div class="vehicleInfo">
<span><i class="fa fa-user"></i>3</span>
<span>⭐4.2</span>
</div>
</div>

<div class="vehicleCard"
onclick="selectVehicle(this,'Bike',1,6)">
<img src="https://cdn-icons-png.flaticon.com/512/2972/2972183.png">
<h4>Bike</h4>
<div class="vehicleInfo">
<span><i class="fa fa-user"></i>1</span>
<span>⭐4.3</span>
</div>
</div>

</div>

</div>

<div class="summary">

<h3>Ride Summary</h3>

Vehicle: <span id="vehicleName">None</span><br>

Passengers

<div class="passengerBox">
<button type="button" onclick="changePassenger(-1)">-</button>
<span id="passengerCount">1</span>
<button type="button" onclick="changePassenger(1)">+</button>
</div>

Distance: <span id="distance">0</span> km

<div class="total">
₹ <span id="fare">0</span>
</div>

<h4>Payment</h4>

<div class="paymentBox">

<label class="payCard">
<input type="radio" name="payment" value="Cash" checked>
<i class="fa-solid fa-money-bill-wave"></i>
<div>Cash</div>
</label>

<label class="payCard">
<input type="radio" name="payment" value="Card">
<i class="fa-solid fa-credit-card"></i>
<div>Card</div>
</label>

<label class="payCard">
<input type="radio" name="payment" value="UPI">
<i class="fa-brands fa-google-pay"></i>
<div>UPI</div>
</label>

</div>

<input type="hidden" name="vehicle" id="vehicleInput">
<input type="hidden" name="passengers" id="passengersInput" value="1">
<input type="hidden" name="distance" id="distanceInput">
<input type="hidden" name="fare" id="fareInput">

<button class="bookBtn" name="book">
Confirm Ride
</button>

</div>

</div>

</form>

<script>

let map
let pickupMarker
let dropMarker
let line
let baseRate=0
let passenger=1

function initMap(){

map = L.map('map',{
zoomControl:false
}).setView([28.6139,77.2090],11)

L.control.zoom({
position:'bottomright'
}).addTo(map)

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
maxZoom:19
}).addTo(map)

}

function calcRoute(){

let pickup=[28.6448,77.2403]
let drop=[28.4595,77.0266]

if(pickupMarker) map.removeLayer(pickupMarker)
if(dropMarker) map.removeLayer(dropMarker)
if(line) map.removeLayer(line)

pickupMarker=L.marker(pickup).addTo(map)
dropMarker=L.marker(drop).addTo(map)

line=L.polyline([pickup,drop],{
color:"#FFD700",
weight:5
}).addTo(map)

let dist=20

document.getElementById("distance").innerText=dist
document.getElementById("distanceInput").value=dist

calcFare()

}

function selectVehicle(el,name,max,rate){

document.querySelectorAll(".vehicleCard").forEach(v=>v.classList.remove("selected"))

el.classList.add("selected")

document.getElementById("vehicleName").innerText=name
document.getElementById("vehicleInput").value=name

baseRate=rate

calcFare()

}

function changePassenger(val){

passenger+=val

if(passenger<1) passenger=1
if(passenger>5) passenger=5

document.getElementById("passengerCount").innerText=passenger
document.getElementById("passengersInput").value=passenger

}

function calcFare(){

let dist=parseFloat(document.getElementById("distanceInput").value||0)

let total=Math.round(dist*baseRate)

document.getElementById("fare").innerText=total
document.getElementById("fareInput").value=total

}

window.onload=initMap

</script>

</body>
</html>

