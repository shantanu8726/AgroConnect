<?php

$result = null;

if(isset($_POST['detect'])){

    $image = $_FILES['image']['tmp_name'];

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "http://127.0.0.1:5000/predict");
    curl_setopt($ch, CURLOPT_POST, true);

    $data = [
        'image' => new CURLFile($image)
    ];

    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);

    $result = json_decode($response, true);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>AI Detection</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="text-center text-success">🤖 AI Disease Detection</h2>

<form method="POST" enctype="multipart/form-data" class="mt-4">

<input type="file" name="image" class="form-control mb-3" required>

<button name="detect" class="btn btn-success w-100">Detect</button>

</form>

<?php if($result){ ?>

<div class="card mt-4 p-4 shadow">

<h4 class="text-danger">Disease: <?php echo $result['disease']; ?></h4>

<p><b>Solution:</b> <?php echo $result['solution']; ?></p>

</div>

<?php } ?>

</div>

</body>
</html>
