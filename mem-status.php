<?php 
    require('validation.php');
    include('database.php');
    
    $conn = mysqli_connect($host, $user, $paswoord, $database);
    
    // Check if connection was successful
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
    
    // Function to sanitize input
    function validate($data) {
        return htmlspecialchars(stripslashes(trim($data)));
    }
    
    // Check if student number is provided
    if (isset($_POST['studentnumber'])) {
        $student_number = validate($_POST['studentnumber']);
    
        // Escape the input to prevent SQL injection
        $student_number = mysqli_real_escape_string($conn, $student_number);
    
        // Query to fetch membership status
        $check_status_sql = "SELECT `mem_fee_status` FROM `member_list` WHERE `student_number` = '$student_number'";
        $check_status_result = mysqli_query($conn, $check_status_sql);
    

        $paid_members_sql = "SELECT * FROM `member_list` WHERE mem_fee_status = 'paid'";
		$paid_members_result = mysqli_query($conn, $paid_members_sql);
		while($row = mysqli_fetch_array($paid_members_result)) {
			$paid_name[] = $row['name'];
		}
		$paid_members_count = count($paid_name);
        if ($check_status_result) {
            if (mysqli_num_rows($check_status_result) > 0) {
                $row = mysqli_fetch_assoc($check_status_result);
                $mem_fee_status = $row['mem_fee_status'];
    
                // Display status
                if ($mem_fee_status == 'paid') {
                    header("Location: mem-status.php?message=Congratulation you are a MEMBER!"); }

                } else {
                    header("Location: mem-status.php?message=you are a unpaid!");
                }
            } else {
                echo "<p style='color: orange;'>Student number not found.</p>";
            }
    } 
    else {
            echo "<p style='color: red;'>Query failed: " . mysqli_error($conn) . "</p>";
        }
    

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership Status</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f9;
}
.form-container {
    max-width: 100%;
    height: 300px;
    padding: 50px;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
}
.form-container h2 {
    text-align: center;
    margin-bottom: 20px;
}
.form-container label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}
.form-container input[type="text"],
.form-container textarea {
    width: 95%;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 4px;
}
.form-container input[type="submit"] {
    width: 100%;
    padding: 10px;
    background-color: orange;
    color: var(--white);
    border: none;
    border-radius: 4px;
    cursor: pointer;
}
.form-container input[type="submit"]:hover {
    background-color: lightsalmon;
}
.message{
    text-align: center;
    font-weight: bold;
    color: orange;
    font-size: 20px;
}
    </style>
</head>
<body>
    <div class="form-container">
        <h2>MEMBERSHIP STATUS</h2>
        <form action="mem-status.php" method="post">
            <label for="studentnumber">Student Number:</label>
            <input type="text" id="studentnumber" name="studentnumber" required>
            <input type="submit" value="SUBMIT">
            <?php if(isset($_GET['message'])) {
					?> <p> <?php echo $_GET['message'] ?> </p> 
				<?php } ?>
        </form>
</body>
</html>