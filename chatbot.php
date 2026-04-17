<?php
include("db/config.php");

$userMsg = $_POST['message'];

$sql = "SELECT * FROM chatbot WHERE question LIKE '%$userMsg%'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);
    echo $row['answer'];
}else{
    echo "Sorry, I don't understand. Try another question.";
}
?>
