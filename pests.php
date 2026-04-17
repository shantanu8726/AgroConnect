<?php
session_start();
include("db/config.php");

// 🔐 Login check
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// 🔍 SEARCH
$search = "";

if(isset($_GET['search']) && !empty($_GET['search'])){
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $query = "SELECT * FROM pest_diseases 
              WHERE crop LIKE '%$search%' 
              OR disease LIKE '%$search%' 
              OR solution LIKE '%$search%'
              ORDER BY id DESC";
} else {
    $query = "SELECT * FROM pest_diseases ORDER BY id DESC";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Pest Control</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#eef5ee;
}

.card{
    border-radius:12px;
    transition:0.3s;
    overflow:hidden;
    height:100%;
}

.card:hover{
    transform:scale(1.03);
}

.card img{
    width:100%;
    height:200px;
    object-fit:cover;
}
</style>

</head>

<body>

<div class="container mt-4">

<!-- 🔹 HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
<h2 class="text-success">🐛 Pest Control</h2>

<div>
<span class="me-3">Welcome, <b><?php echo htmlspecialchars($user); ?></b></span>
<a href="dashboard.php" class="btn btn-secondary">⬅ Back</a>
</div>
</div>

<!-- 🔍 SEARCH -->
<form method="GET" class="mb-4">
<div class="row">
<div class="col-md-10">
<input type="text" name="search" class="form-control" 
placeholder="Search crop or disease..." 
value="<?php echo htmlspecialchars($search); ?>">
</div>
<div class="col-md-2">
<button class="btn btn-success w-100">Search</button>
</div>
</div>
</form>

<!-- 📦 DATA -->
<div class="row">

<?php 
if(mysqli_num_rows($result) > 0){
while($row = mysqli_fetch_assoc($result)) { 
?>

<div class="col-md-4 mb-4 d-flex">
<div class="card shadow w-100">

<!-- 🖼 IMAGE (default use hoga) -->
<img src="images/default.jpg">

<div class="card-body">

<h5 class="text-success">
<?php echo htmlspecialchars($row['disease']); ?>
</h5>

<p><strong>🌾 Crop:</strong> 
<?php echo htmlspecialchars($row['crop']); ?>
</p>

<p><strong>💊 Solution:</strong><br>
<?php echo nl2br(htmlspecialchars($row['solution'])); ?>
</p>

</div>

</div>
</div>

<?php 
} 
} else { 
?>

<div class="col-12">
<div class="alert alert-warning text-center">
No data found 😕
</div>
</div>

<?php } ?>

</div>

</div>

</body>
</html>
