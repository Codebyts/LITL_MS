<?php
	require('validation.php');

    include('database.php');
	$conn = mysqli_connect($host, $user, $paswoord, $database);

    $officer_id = $_SESSION['officer_id'];

	if (!$conn) {
		echo 'Failed to connect to the database';
	} else {
        $officer_list_sql = "SELECT `name`, `position` FROM `accounts` WHERE `officer_id`!='$officer_id';";
		$officer_list_result = mysqli_query($conn, $officer_list_sql);
		while($row = mysqli_fetch_array($officer_list_result)) {
			$name[] = $row['name'];
			$position[] = $row['position'];
		}
		$officer_list_count = count($name);

        $officer_ratings_sql = "SELECT * FROM `ratings` ORDER BY `name`;";
        $officer_ratings_result = mysqli_query($conn, $officer_ratings_sql);
        while($row = mysqli_fetch_array($officer_ratings_result)) {
            $id[] = $row['id'];
            $rating_name[] = $row['name'];
            $rating[] = $row['rating'];
        }
        $officer_ratings_count = count($rating_name);
    }

    $string_names = implode('|', $name);
    $_SESSION['names'] = $string_names;
    $_SESSION['officer_list_count'] = $officer_list_count;


?>

<?php if($_SESSION['officer_id']!="202425-01") { ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Officers</title>
        <link rel="icon" type="image/x-icon" href="src/LITL-Logo.png">
        <link rel="stylesheet" href="style/dashboard-style.css">
        <link rel="stylesheet" href="style/nav-side.css">
        <link rel="stylesheet" href="style/officer-style.css">
        <link rel="stylesheet" href="style/footer-style.css">
        <link rel="stylesheet" href="style/button.css">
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
                    <li><a href="dashboard.php" >DASHBOARD</a></li>

                    <li><a href="member-list.php?section=1-1"></i> MEMBER LIST</a></li>

                    <li><a href="officer.php" class="active">OFFICERS</a></li>

                    <li><a href="help-desk.php">HELP DESK</a></li>
                </ul>
            </aside>
                <!-- SIDEBAR -->

                <section id="content">
            <nav>
                <H1>OFFICER</H1>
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
        <h2>Rate Each Person</h2>
        <form action="officer-action.php" method="post">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Rating</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 0;
                    while($i<=($officer_list_count-1)) {?>
                    <tr>
                        <td> <?php echo $name[$i] ?> </td>
                        <td> <?php echo $position[$i] ?> </td>
                        <td>
                            <div class="rating">
                                <input type="radio" id="<?php echo $name[$i]?>star5" name="<?php echo $name[$i]?>rating" value="5">
                                <label for="<?php echo $name[$i]?>star5">★</label>
                                <input type="radio" id="<?php echo $name[$i]?>star4" name="<?php echo $name[$i]?>rating" value="4">
                                <label for="<?php echo $name[$i]?>star4">★</label>
                                <input type="radio" id="<?php echo $name[$i]?>star3" name="<?php echo $name[$i]?>rating" value="3">
                                <label for="<?php echo $name[$i]?>star3">★</label>
                                <input type="radio" id="<?php echo $name[$i]?>star2" name="<?php echo $name[$i]?>rating" value="2">
                                <label for="<?php echo $name[$i]?>star2">★</label>
                                <input type="radio" id="<?php echo $name[$i]?>star1" name="<?php echo $name[$i]?>rating" value="1">
                                <label for="<?php echo $name[$i]?>star1">★</label>
                            </div>
                        </td>
                    </tr>
                    <?php $i++;
                    } ?>
                </tbody>
            </table>
            <input type="submit" value="Submit Ratings" class="btn"> 
            <?php if(isset($_GET['message'])) { ?>
            <p> <?php echo $_GET['message']; ?> </p> 
            <?php } ?>
        </form>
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


<?php } else { ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Officers</title>
        <link rel="icon" type="image/x-icon" href="src/LITL-Logo.png">
        <link rel="stylesheet" href="style/dashboard-style.css">
        <link rel="stylesheet" href="style/nav-side.css">
        <link rel="stylesheet" href="style/officer-style.css">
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
                    <li><a href="dashboard.php" >DASHBOARD</a></li>

                    <li><a href="member-list.php?section=1-1"></i> MEMBER LIST</a></li>

                    <li><a href="officer.php" class="active">OFFICERS</a></li>

                    <li><a href="help-desk.php">HELP DESK</a></li>
                </ul>
            </aside>
                <!-- SIDEBAR -->

                <section id="content">
            <nav>
                <h1>OFFICER</h1>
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
                <h2> Officer Ratings </h2>
                <?php $i = 0; 
                while($i<=($officer_ratings_count-1)) { ?>
                    <div class="reviews"> 
		    		<p> <b> Name: </b> <?php echo $rating_name[$i]; ?> </p>
		    		<p> <b> Rating: </b> <?php echo $rating[$i]; ?> </p>
		    		<h5> Review ID: <?php echo $id[$i]; ?> &nbsp&nbsp </h5>
		    	</div>
                <?php 
                $i++;
                } ?>
        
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
<?php } ?>