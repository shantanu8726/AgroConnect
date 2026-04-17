<?php
session_start();
include("db/config.php");

$error = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result) == 1){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password,$user['password'])){

            // ✅ Session set
            $_SESSION['user'] = $user['name'];

            // ✅ Direct dashboard pe bhej do
            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Wrong Password";
        }

    } else {
        $error = "User not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Agro Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:linear-gradient(120deg,#a8e063,#56ab2f);">

<div class="container mt-5">

<div class="card shadow-lg p-4 mx-auto" style="max-width:420px;border-radius:15px;">

<h3 class="text-center text-success mb-3">🌾 Agro Login</h3>

<?php if($error!=""){ ?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

<input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button type="submit" name="login" class="btn btn-success w-100">
Login
</button>

</form>

<p class="text-center mt-3">
New User?
<a href="register.php">Register</a>
</p>

</div>

</div>

</body>
</html>
