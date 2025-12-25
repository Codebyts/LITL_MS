<?php
require('validation.php');

include('database.php');
$conn = mysqli_connect($host, $user, $paswoord, $database);

function validate($data){
   $data = trim($data);
   $data = stripslashes($data);
   $data = htmlspecialchars($data);
   return $data;
}

$officer_list_count = $_SESSION['officer_list_count'];
$name = explode('|', $_SESSION['names']);

$i = 0;
while($i<=($officer_list_count-1)) {
    $id = $name[$i]."rating";

    $send_rating_sql = "INSERT INTO `ratings` (`name`, `rating`) VALUES ('$name[$i]', '$_POST[$id]');";
    $send_rating_result = mysqli_query($conn, $send_rating_sql);

    if($send_rating_result) {
        header("Location: officer.php?message=Your rating has been sent!");
    }
    
    $i++;
}
?>