<?php
session_start();
include("db/config.php");

// 🔐 Login check
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// 🔢 COUNTS
$crops = mysqli_query($conn,"SELECT COUNT(*) as total FROM sell_crops");
$cropCount = mysqli_fetch_assoc($crops)['total'] ?? 0;

$pests = mysqli_query($conn,"SELECT COUNT(*) as total FROM pest_diseases");
$pestCount = mysqli_fetch_assoc($pests)['total'] ?? 0;

$seeds = mysqli_query($conn,"SELECT COUNT(*) as total FROM seeds");
$seedCount = mysqli_fetch_assoc($seeds)['total'] ?? 0;

$farmers = mysqli_query($conn,"SELECT COUNT(*) as total FROM farmers");
$farmerCount = mysqli_fetch_assoc($farmers)['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Agro Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{ background:#f5f5f5; }

.card{
    border-radius:12px;
    transition:0.3s;
}
.card:hover{ transform:scale(1.05); }

.card img{
    height:180px;
    object-fit:cover;
}

/* 💬 Floating Chat Icon */
#chatIcon{
position:fixed;
bottom:20px;
right:20px;
background:#28a745;
color:white;
font-size:22px;
padding:14px;
border-radius:50%;
cursor:pointer;
box-shadow:0 4px 10px rgba(0,0,0,0.3);
z-index:999;
}

/* 🤖 Chatbox */
#chatBox{
position:fixed;
bottom:80px;
right:20px;
width:300px;
background:white;
border-radius:10px;
box-shadow:0 4px 15px rgba(0,0,0,0.3);
display:none;
flex-direction:column;
overflow:hidden;
z-index:999;
}

.chat-header{
background:#28a745;
color:white;
padding:10px;
font-weight:bold;
}

.chat-body{
height:220px;
overflow-y:auto;
padding:10px;
font-size:14px;
}

.chat-footer{
display:flex;
}

.chat-footer input{
flex:1;
padding:8px;
border:none;
border-top:1px solid #ddd;
}

.chat-footer button{
background:#28a745;
color:white;
border:none;
padding:8px 12px;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-success px-4">
<span class="navbar-brand fw-bold">🌾 Agro Dashboard</span>

<div class="text-white">
Welcome, <b><?php echo htmlspecialchars($user); ?></b>
<a href="logout.php" class="btn btn-light btn-sm ms-3">Logout</a>
</div>
</nav>

<div class="container mt-5">

<h2 class="text-center text-success mb-4">🌿 Agro Dashboard</h2>

<!-- STATS -->
<div class="row text-center mb-4">

<div class="col-md-3">
<div class="card shadow p-3">
<h5>👨‍🌾 Farmers</h5>
<h2><?php echo $farmerCount; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card shadow p-3">
<h5>🌾 Crops</h5>
<h2 class="text-success"><?php echo $cropCount; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card shadow p-3">
<h5>🐛 Diseases</h5>
<h2 class="text-danger"><?php echo $pestCount; ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card shadow p-3">
<h5>🌱 Seeds</h5>
<h2 class="text-primary"><?php echo $seedCount; ?></h2>
</div>
</div>

</div>

<!-- WEATHER + MARKET -->
<div class="row mb-4">

<div class="col-md-6">
<div class="card shadow p-3 text-center">
<h5>🌦 Weather Today</h5>
<p><b>City:</b> Delhi</p>
<p><b>Temperature:</b> 30°C</p>
<p><b>Humidity:</b> 60%</p>
</div>
</div>

<div class="col-md-6">
<div class="card shadow p-3 text-center">
<h5>💰 Crop Market Prices</h5>
<p>🌾 Wheat : ₹2400</p>
<p>🌽 Corn : ₹1800</p>
<p>🍚 Rice : ₹2100</p>
</div>
</div>

</div>

<!-- FEATURES -->
<div class="row g-4">
<!-- AI Disease Detection -->
<div class="col-md-3">
<a href="detect_ai.php" style="text-decoration:none;color:inherit;">
<div class="card shadow">
<img src="images/ai.jpg">
<div class="card-body text-center">
<h5>AI Disease Detect</h5>
</div>
</div>
</a>
</div>


<div class="col-md-3">
<a href="seeds.php">
<div class="card shadow">
<img src="images/seeds.jpg">
<div class="card-body text-center">
<h5>Seeds Info</h5>
</div>
</div>
</a>
</div>

<div class="col-md-3">
<a href="farmers.php">
<div class="card shadow">
<img src="images/farmer.jpg">
<div class="card-body text-center">
<h5>Farmers</h5>
</div>
</div>
</a>
</div>

<div class="col-md-3">
<a href="sell.php">
<div class="card shadow">
<img src="images/sell.jpg">
<div class="card-body text-center">
<h5>Sell Crops</h5>
</div>
</div>
</a>
</div>

<div class="col-md-3">
<a href="pests.php">
<div class="card shadow">
<img src="images/pest.jpg">
<div class="card-body text-center">
<h5>Pest Control</h5>
</div>
</div>
</a>
</div>

</div>

<!-- CHART -->
<div class="row mt-5">
<div class="col-md-12">
<div class="card shadow p-4">

<h5 class="text-center mb-4">📊 Agro Data Overview</h5>
<canvas id="agroChart"></canvas>

</div>
</div>
</div>

</div>

<!-- 💬 CHAT ICON -->
<div id="chatIcon" onclick="toggleChat()">💬</div>

<!-- 🤖 CHATBOX -->
<div id="chatBox">

<div class="chat-header">
Agro Chatbot 🌱
<span onclick="toggleChat()" style="float:right;cursor:pointer;">✖</span>
</div>

<div class="chat-body" id="chatbox"></div>

<div class="chat-footer">
<input type="text" id="userInput" placeholder="Ask something...">
<button onclick="sendMsg()">Send</button>
</div>

</div>


<!-- FOOTER -->
<footer class="text-center mt-5 p-3 bg-success text-white">
© 2026 Agro Project 🌱
</footer>

<!-- Chart -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('agroChart'), {
type: 'bar',
data: {
labels: ['Farmers','Crops','Diseases','Seeds'],
datasets: [{
data: [
<?php echo $farmerCount; ?>,
<?php echo $cropCount; ?>,
<?php echo $pestCount; ?>,
<?php echo $seedCount; ?>
],
backgroundColor: ['#000','#28a745','#dc3545','#007bff']
}]
},
options: {
plugins:{legend:{display:false}}
}
});

// 🤖 CHATBOT JS
function toggleChat(){
let box = document.getElementById("chatBox");
box.style.display = (box.style.display === "none" || box.style.display === "") 
? "flex" : "none";
}

function sendMsg(){
    let msg = document.getElementById("userInput").value;
    if(msg.trim() === "") return;

    let chatbox = document.getElementById("chatbox");

    chatbox.innerHTML += "<p><b>You:</b> "+msg+"</p>";

    let xhr = new XMLHttpRequest();
    xhr.open("POST","chatbot.php",true);
    xhr.setRequestHeader("Content-type","application/x-www-form-urlencoded");

    xhr.onload = function(){
        chatbox.innerHTML += "<p><b>Bot:</b> "+this.responseText+"</p>";
        chatbox.scrollTop = chatbox.scrollHeight;
    }

    xhr.send("message="+msg);
    document.getElementById("userInput").value="";
}
</script>

</body>
</html>
