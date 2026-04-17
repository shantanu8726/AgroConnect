<?php
session_start();

// 🔐 Login check
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// 🌱 Static seeds data
$seeds = [
    [
        "name" => "Wheat",
        "quality" => "High",
        "season" => "Winter",
        "soil" => "Loamy",
        "image" => "images/wheat.jpg"
    ],
    [
        "name" => "Rice",
        "quality" => "Premium",
        "season" => "Monsoon",
        "soil" => "Clay",
        "image" => "images/rice.jpg"
    ],
    [
        "name" => "Maize",
        "quality" => "Good",
        "season" => "Summer",
        "soil" => "Sandy",
        "image" => "images/maize.jpg"
    ]
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Seeds Information</title>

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
transform:scale(1.05);
}
</style>

</head>

<body>

<!-- 🔹 NAVBAR -->
<nav class="navbar navbar-dark bg-success px-4">
<span class="navbar-brand fw-bold">🌾 Agro Seeds</span>

<div class="text-white">
Welcome, <b><?php echo htmlspecialchars($user); ?></b>
<a href="dashboard.php" class="btn btn-light btn-sm ms-3">Dashboard</a>
</div>
</nav>


<div class="container mt-5">

<h2 class="text-center text-success mb-4">🌱 Available Seeds</h2>

<div class="row g-4">

<?php foreach ($seeds as $seed) { ?>

<div class="col-md-4">
<div class="card shadow h-100">

<img src="<?php echo $seed['image']; ?>" class="card-img-top" height="220" style="object-fit:cover;">

<div class="card-body">

<h5 class="card-title text-success">
<?php echo htmlspecialchars($seed['name']); ?> Seeds
</h5>

<p class="card-text">
<strong>Quality:</strong> <?php echo htmlspecialchars($seed['quality']); ?><br>
<strong>Season:</strong> <?php echo htmlspecialchars($seed['season']); ?><br>
<strong>Soil:</strong> <?php echo htmlspecialchars($seed['soil']); ?>
</p>

<a href="buy_seed.php?seed=<?php echo urlencode($seed['name']); ?>" 
class="btn btn-success w-100">
Buy Seeds
</a>

</div>

</div>
</div>

<?php } ?>

</div>

</div>


<!-- 🔹 FOOTER -->
<footer class="text-center mt-5 p-3 bg-success text-white">
© 2026 Agro Project 🌱
</footer>

</body>
</html>
