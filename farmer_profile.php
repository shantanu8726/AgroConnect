<?php
include("db/config.php");

// check farmer name
if(!isset($_GET['name'])){
    echo "No farmer selected";
    exit();
}

$name = mysqli_real_escape_string($conn, $_GET['name']);

// farmer ke saare crops fetch
$query = "SELECT * FROM sell_crops WHERE farmer_name='$name'";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0){
    echo "Farmer not found";
    exit();
}

// first row for profile info
$farmer = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Farmer Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#eef5ee;">

<div class="container mt-5">

<a href="sell.php" class="btn btn-secondary mb-3">⬅ Back</a>

<!-- 👨 Farmer Info -->
<div class="card p-4 shadow text-center mb-4">

<h3 class="text-success"><?php echo htmlspecialchars($farmer['farmer_name']); ?></h3>

<p>📞 <?php echo htmlspecialchars($farmer['contact']); ?></p>
<p>📍 <?php echo htmlspecialchars($farmer['location']); ?></p>

</div>

<!-- 🌾 Crops -->
<h4 class="text-success mb-3">🌾 Crops by Farmer</h4>

<div class="row">

<?php 
// reset pointer
mysqli_data_seek($result, 0);

while($row = mysqli_fetch_assoc($result)) { 
?>

<div class="col-md-4 mb-4">

<div class="card shadow h-100">

<?php 
$img = "images/" . strtolower($row['crop']) . ".jpg";
if(file_exists($img)){
?>
<img src="<?php echo $img; ?>" class="card-img-top" height="200" style="object-fit:cover;">
<?php } else { ?>
<img src="images/default.jpg" class="card-img-top" height="200" style="object-fit:cover;">
<?php } ?>

<div class="card-body text-center">

<h5 class="text-success"><?php echo htmlspecialchars($row['crop']); ?></h5>

<p>⚖ <?php echo $row['quantity']; ?> kg</p>
<p>💰 ₹<?php echo $row['price']; ?></p>

<a href="tel:<?php echo $row['contact']; ?>" class="btn btn-primary w-100">
📞 Call Farmer
</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>
