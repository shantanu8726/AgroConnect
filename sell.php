<?php
session_start();
include("db/config.php");

// 🔐 Login check
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// ✅ INSERT DATA
if(isset($_POST['submit'])){

    $farmer = mysqli_real_escape_string($conn, $_POST['farmer_name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $crop = mysqli_real_escape_string($conn, $_POST['crop']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);

    $query = "INSERT INTO sell_crops 
              (farmer_name, contact, crop, quantity, price, location)
              VALUES 
              ('$farmer', '$contact', '$crop', '$quantity', '$price', '$location')";

    mysqli_query($conn, $query);

    header("Location: sell.php");
    exit();
}

// ✅ FETCH DATA
$result = mysqli_query($conn, "SELECT * FROM sell_crops ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Sell Crops</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background:#eef5ee;
}

.card{
border-radius:12px;
transition:0.3s;
}

.card:hover{
transform: scale(1.05);
}

.card img{
height:200px;
object-fit:cover;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-success px-4">
<span class="navbar-brand fw-bold">🌾 Sell Crops</span>

<div class="text-white">
Welcome, <b><?php echo htmlspecialchars($user); ?></b>
<a href="dashboard.php" class="btn btn-light btn-sm ms-3">Dashboard</a>
</div>
</nav>

<div class="container mt-5">

<!-- HEADER -->
<div class="d-flex justify-content-between mb-4">
<h2 class="text-success">🌾 Farmers Selling Crops</h2>

<button class="btn btn-success" onclick="toggleForm()">
+ Add Your Crop
</button>
</div>

<!-- FORM -->
<div id="formSection" style="display:none;">

<div class="card p-4 mb-4 shadow">

<form method="POST">

<input type="text" name="farmer_name" class="form-control mb-2"
value="<?php echo htmlspecialchars($user); ?>"
required>

<input type="text" name="contact" class="form-control mb-2" placeholder="Contact Number" required>

<input type="text" name="crop" class="form-control mb-2" placeholder="Crop Name (e.g. wheat)" required>

<input type="number" name="quantity" class="form-control mb-2" placeholder="Quantity (kg)" required>

<input type="number" name="price" class="form-control mb-2" placeholder="Price (₹)" required>

<!-- 🆕 LOCATION -->
<input type="text" name="location" class="form-control mb-2" placeholder="Location (Village/City)" required>

<button type="submit" name="submit" class="btn btn-success w-100">
Submit
</button>

</form>

</div>

</div>

<!-- CROPS DISPLAY -->
<div class="row">

<?php 
if(mysqli_num_rows($result) > 0){
while($row = mysqli_fetch_assoc($result)) { 
?>

<div class="col-md-4 mb-4">

<div class="card shadow h-100">

<?php 
$img = "images/" . strtolower($row['crop']) . ".jpg";
if(file_exists($img)){
?>
<img src="<?php echo $img; ?>" class="card-img-top">
<?php } else { ?>
<img src="images/default.jpg" class="card-img-top">
<?php } ?>

<div class="card-body">

<h5 class="card-title text-success">
<?php echo htmlspecialchars($row['crop']); ?>
</h5>

<p>
<b>👨 Farmer:</b> 
<a href="farmer_profile.php?name=<?php echo urlencode($row['farmer_name']); ?>">
<?php echo htmlspecialchars($row['farmer_name']); ?>
</a>
</p>


<p><b>📍 Location:</b> <?php echo htmlspecialchars($row['location']); ?></p>

<p><b>📞 Contact:</b> <?php echo htmlspecialchars($row['contact']); ?></p>

<p><b>⚖ Quantity:</b> <?php echo $row['quantity']; ?> kg</p>

<p><b>💰 Price:</b> ₹<?php echo $row['price']; ?></p>

<!-- 📞 CALL BUTTON -->
<a href="tel:<?php echo $row['contact']; ?>" class="btn btn-primary w-100 mb-2">
📞 Contact Seller
</a>

<!-- 🔘 INTERESTED BUTTON -->
<button class="btn btn-success w-100" onclick="alert('Seller will contact you soon!')">
✔ Interested
</button>

</div>

</div>

</div>

<?php 
} 
} else { 
?>

<div class="col-12">
<div class="alert alert-warning text-center">
No crops added yet 😕
</div>
</div>

<?php } ?>

</div>

</div>

<script>
function toggleForm(){
var x = document.getElementById("formSection");

if(x.style.display === "none"){
    x.style.display = "block";
} else {
    x.style.display = "none";
}
}
</script>

</body>
</html>
