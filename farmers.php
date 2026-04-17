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

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $village = mysqli_real_escape_string($conn, $_POST['village']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $crop = mysqli_real_escape_string($conn, $_POST['crop']);

    // ✅ IMAGE UPLOAD
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if($image != ""){
        move_uploaded_file($tmp, "images/".$image);
    } else {
        $image = "farmer.jpg"; // default image
    }

    $query = "INSERT INTO farmers (name, village, contact, crop, image)
              VALUES ('$name','$village','$contact','$crop','$image')";

    mysqli_query($conn, $query);

    header("Location: farmers.php");
    exit();
}

// ✅ FETCH DATA
$result = mysqli_query($conn, "SELECT * FROM farmers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Farmers Section</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background:#eef5ee;
}

.card{
border-radius:12px;
transition:0.3s;
overflow:hidden;
}

.card:hover{
transform: scale(1.05);
}

img{
object-fit:cover;
}
</style>

</head>

<body>

<!-- 🔹 NAVBAR -->
<nav class="navbar navbar-dark bg-success px-4">
<span class="navbar-brand fw-bold">👨‍🌾 Farmers Network</span>

<div class="text-white">
Welcome, <b><?php echo htmlspecialchars($user); ?></b>
<a href="dashboard.php" class="btn btn-light btn-sm ms-3">Dashboard</a>
</div>
</nav>


<div class="container mt-5">

<!-- 🔹 HEADER -->
<div class="d-flex justify-content-between mb-4">
<h2 class="text-success">👨‍🌾 Farmers List</h2>

<button class="btn btn-success" onclick="toggleForm()">
+ Add Farmer
</button>
</div>


<!-- 🔹 ADD FORM -->
<div id="formSection" style="display:none;">

<div class="card p-4 mb-4 shadow">

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" class="form-control mb-2" placeholder="Farmer Name" required>

<input type="text" name="village" class="form-control mb-2" placeholder="Village" required>

<input type="text" name="contact" class="form-control mb-2" placeholder="Contact Number" required>

<input type="text" name="crop" class="form-control mb-2" placeholder="Main Crop" required>

<!-- ✅ IMAGE FIELD -->
<input type="file" name="image" class="form-control mb-2">

<button type="submit" name="submit" class="btn btn-success w-100">
Add Farmer
</button>

</form>

</div>

</div>


<!-- 🔹 FARMERS DISPLAY -->
<div class="row">

<?php 
if(mysqli_num_rows($result) > 0){
while($row = mysqli_fetch_assoc($result)) { 
?>

<div class="col-md-4 mb-4">

<div class="card shadow h-100">

<!-- ✅ DYNAMIC IMAGE -->
<img src="images/<?php echo $row['image']; ?>" height="200">

<div class="card-body">

<h5 class="card-title text-success">
<?php echo htmlspecialchars($row['name']); ?>
</h5>

<p><b>📍 Location:</b> <?php echo htmlspecialchars($row['location']); ?></p>


<p><b>🌾 Crop:</b> <?php echo htmlspecialchars($row['crop']); ?></p>

<p><b>📞 Contact:</b> <?php echo htmlspecialchars($row['contact']); ?></p>

<!-- 📞 Call -->
<a href="tel:<?php echo $row['contact']; ?>" class="btn btn-primary w-100 mb-2">
Call Farmer
</a>

<!-- 💬 WhatsApp -->
<a href="https://wa.me/91<?php echo $row['contact']; ?>" target="_blank" 
class="btn btn-success w-100">
WhatsApp
</a>

</div>

</div>

</div>

<?php 
} 
} else { 
?>

<div class="col-12">
<div class="alert alert-warning text-center">
No farmers added yet 😕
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
