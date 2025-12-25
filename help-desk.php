<?php
	require('validation.php');

	include('database.php');
	$conn = mysqli_connect($host, $user, $paswoord, $database);

	// Check connection
	if ($conn->connect_error) {
		die("Connection failed: " . $conn->connect_error);
	}

	// Check if form is submitted
	if ($_SERVER["REQUEST_METHOD"] == "POST") {
		$name = $_POST['name'];
		$studentnumber = $_POST['studentnumber'];
		$concern = $_POST['concern'];

		// Prepare SQL statement to insert data
		$send_sql = "INSERT INTO `help_desk` (`name`, `student_number`, concern) VALUES ('$name','$studentnumber', '$concern' )";

		$update_status_result = mysqli_query($conn, $send_sql);

		if($send_sql) {
		header("Location: help-desk.php?message=Your concern has been send!"); }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help Desk</title>
	<link rel="icon" type="image/x-icon" href="src/LITL-Logo.png">
    <link rel="stylesheet" href="style/help-desk-style.css">
	<link rel="stylesheet" href="style/nav-side.css">
	<link rel="stylesheet" href="style/footer-style.css">
</head>
<body>
	<div class="container">
		<!-- SIDEBAR -->
		<aside id="sidebar">
			<a href="#" class="brand">
				<img src="src/LITL-Logo.png" alt="" width="100px" height="80px" class="brand-logo"><br>
                    <span class="brand-name">LITL Management System</span>
			</a>
			<ul class="side-menu">
				<li><a href="dashboard.php">DASHBOARD</a></li>

				<li><a href="member-list.php"></i> MEMBER LIST</a></li>

				<li><a href="officer.php">OFFICERS</a></li>

				<li><a href="help-desk.php" class="active">HELP DESK</a></li>
			</ul>
		</aside>
			<!-- SIDEBAR -->

			<section id="content">
		<nav>
			<H1>HELP DESK</H1>
			<!--Profile-->
			<span class="divider"></span>
			<div class="profile">
				<img src="src/LITL-Logo.png" alt="">
				<ul class="profile-link">
					
					<li><a href="logout.php">Logout</a></li>
				</ul>
			</div>
		</nav>
			
		<!-- Main -->
		<main>
		<div class="form-container">
			<h2>Concern Form</h2>
			<form action="help-desk.php" method="post">
				<label for="name">Name:</label>
				<input type="text" id="name" name="name" required>

				<label for="studentnumber">Student Number:</label>
				<input type="text" id="studentnumber" name="studentnumber" required>

				<label for="concern">Concern:</label>
				<textarea id="concern" name="concern" rows="4" required></textarea>

				<input type="submit" value="SUBMIT">
				<?php if(isset($_GET['message'])) {
					?> <p> <?php echo $_GET['message'] ?> </p> 
				<?php } ?>
			</form>
    	</div>
		</main>
	</section>
	</div>
	
	<!-- Footer -->
	<div id="footer"></div>

    <script>
        fetch('footer.html')
        .then(response => response.text())
        .then(data => {
            document.getElementById('footer').innerHTML = data;
        });
    </script>
	<!-- Footer -->

	<script src="script/nav.js"></script>
</body>
</html>