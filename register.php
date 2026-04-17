<?php
include("db/config.php");

$message = "";

if (isset($_POST['register'])) {

    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Check if email already exists
    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$check);

    if(mysqli_num_rows($result) > 0){
        $message = "Email already registered!";
    }
    else{

        $query = "INSERT INTO users (name,email,password)
                  VALUES ('$name','$email','$hashed_password')";

        if(mysqli_query($conn,$query)){
            header("Location: login.php");
            exit();
        }
        else{
            $message = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Agro Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:linear-gradient(120deg,#a8e063,#56ab2f);">

<div class="container mt-5">

<div class="card shadow-lg p-4 mx-auto" style="max-width:420px;border-radius:15px;">

<h3 class="text-center text-success mb-3">🌾 Agro Register</h3>

<?php if($message!=""){ ?>

<div class="alert alert-danger">
<?php echo $message; ?>
</div>

<?php } ?>

<form method="POST">

<input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>

<input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button type="submit" name="register" class="btn btn-success w-100">
Create Account
</button>

</form>

<p class="text-center mt-3">
Already have account?
<a href="login.php">Login</a>
</p>

</div>

</div>

</body>
</html>
