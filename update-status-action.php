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

$current_section = $_SESSION['current_section'];
$student_number = validate($_POST['studentnumber']);
$update_mem_fee_status = validate($_POST['mem_fee_status']);

$update_status_sql = "UPDATE `member_list` SET `mem_fee_status`='$update_mem_fee_status' WHERE `student_number`='$student_number';";
$update_status_result = mysqli_query($conn, $update_status_sql);

if($update_status_result) {
   header("Location: update-status.php?message=Your payment status has been updated!");
}

?>