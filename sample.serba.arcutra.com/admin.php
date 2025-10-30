<?php 
include("_process.php");

error_reporting(0);

$user =	$_SESSION["UserID"];	
$fullname = $_SESSION["Fullname"];

if($_SESSION["login"]==1){

	session_start();
	$user =	$_SESSION["UserID"];	
	$user_type = $_SESSION["UserType"];

	if($user_type != 1){
		header("Location: ".$redirectMain); /* Redirect browser */
	}
	// echo $_SERVER['REQUEST_URI'];	

}
else{
	session_unset();
	header("Location: ".$baseURL); /* Redirect browser */
    exit();
}


$getSubs = $process->getAllSubscriber();

?>

<!DOCTYPE html>
<html>
<head>
	<title>Smart Gold</title>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    	
    <link rel="stylesheet" href="css/bootstrap.css"/>
    <link rel="stylesheet" href="css/bootstrap-theme.css"/>
    <link rel="stylesheet" href="css/style.css"/>
    <link rel="stylesheet" href="css/jquery-ui.css"/>	

    <script src="js/jquery-3.3.1.slim.js"></script>
    <script src="js/jquery-3.2.1.js"></script>
    <script src="js/jquery-ui.js"></script>
    <script src="js/jquery.validate.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
	<script src="js/bootstrap.js"></script>
	<script src="js/main.js"></script>
</head>
<body>

	<!-- navbar -->
	<nav class="navbar navbar-default">
		<div class="container-fluid">
			<div class="navbar-header">
				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar" aria-expanded="false">
					<span class="icon-bar"></span>	
					<span class="icon-bar"></span>	
					<span class="icon-bar"></span>	
				</button>

				<a class="navbar-brand go-to" href="<?php echo $baseURL?>" go-to="landing-page" style="color: orange"><strong>smartgold.com.my</strong></a>
			</div>

			<div class="collapse navbar-collapse" id="myNavbar">
				<ul class="nav navbar-nav navbar-right">
					<li><a class="go-to auth logout" go-to="about-us" data-toggle="modal" data-target="#regisModal">Logout</a></li>		
				</ul>
			</div>	

		</div>	
	</nav>

	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-12">
				<center>
					
					<h3>Hi! <?php echo $user ?> <small><?php echo " [ ".$fullname." ]";  ?></small></h3>
					<small>Account Type : Admin</small>
					
				</center>
			</div>
		</div>
	</div>

	<div style="padding-top: 40px;"></div>

	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-6">
				<div class="hover read">
					<center>View All Subscriber</center>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="hover create">
					<center>Registeration</center>
				</div>
			</div>
		</div>
	</div>

	<section class="view-all-subscriber">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12">

					<div style="padding-top: 40px;"></div>
					<div class="table-responsive" style="background-color: white;padding: 10px;">
						<center>
						<table class="table table-hover">
							<thead>
						    	<tr>
						    		<th>No</th>
						    		<th>Parent ID</th>
						      		<th>User ID</th>
						      		<th>Full Name</th>
						      		<th>NRIC</th>
						      		<th>Bank</th>
						      		<th>Account No</th>
						      		<th>Phone No</th>
						      		<th>Email</th>
						      		<th>Child of</th>
						      		<th>Investment</th>
						      		<th>Join Since</th>
						      		<th>Status</th>
						      		<th>Edit</th>
						    	</tr>
						  	</thead>
						  	<tbody>

						  		<?php
						  			$max = count($getSubs);
									$count = 0;
									$no = 0;

									while ($count<$max) {

									$no = $count + 1;
						  		?>

						  		<tr>
						  			<td><?php echo $no?></td>
						  			<td><?php echo $getSubs[$count]["id"]?></td>
							  		<td><?php echo $getSubs[$count]["user_id"]?></td>
							  		<td><?php echo $getSubs[$count]["fullname"]?></td>
							  		<td><?php echo $getSubs[$count]["nric"]?></td>
							  		<td><?php echo $getSubs[$count]["bank"]?></td>
							  		<td><?php echo $getSubs[$count]["acc_num"]?></td>
							  		<td><?php echo $getSubs[$count]["phonenum"]?></td>
							  		<td><?php echo $getSubs[$count]["email"]?></td>
							  		<td><?php echo $getSubs[$count]["parent_id"]?></td>
							  		<!-- <td><?php echo $getSubs[$count]["investor_id"]?></td> -->
							  		<td><a href="investment.php?id=<?php echo $getSubs[$count]['id']?>" style="color: blue;">View</a></td>
							  		<td><?php echo date("d/m/Y", strtotime($getSubs[$count]["created_at"])) ?></td>
							  		<td><?php echo $getSubs[$count]["status"]?></td>
							  		<td><a href="edit.php?id=<?php echo $getSubs[$count]['id']?>" style="color: red;">Edit</a></td>
						  		</tr>

						  		<?php
									$count++;
								}
								?>
						  		
						  	</tbody>
						</table>
						</center>
					</div>

				</div>
			</div>
		</div>
		
	</section>


	<section class="insert-new">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-4"></div>
				<div class="col-lg-4">
					<h3 style="text-align: center; padding-top: 50px;">Register New User</h3><br>

					<form enctype='multipart/form-data' method='post' onsubmit="return false"  accept-charset='UTF-8' name="register-form" class="register-form text-center login-container">

						<label>User ID</label>
				  		<input type="text" class="form-control" placeholder="Username" name="username" id="username" style="border-radius: 25px;"><br>

				  		<label>Password</label>
						<input type="password" class="form-control" id="password" name="password" placeholder="Kata Laluan" style="border-radius: 25px;"><br>

						<label>Fullname</label>
				  		<input type="text" class="form-control" placeholder="Full Name" name="fullname" id="fullname" style="border-radius: 25px;"><br>

				  		<label>NRIC</label>
				  		<input type="text" class="form-control" placeholder="NRIC" name="nric" id="nric" style="border-radius: 25px;"><br>

				  		<label>Bank</label>
				  		<input type="text" class="form-control" placeholder="Bank Name" name="bank" id="bank" style="border-radius: 25px;"><br>

				  		<label>Bank Account</label>
				  		<input type="text" class="form-control" placeholder="Bank Account No" name="bank_acc" id="bank_acc" style="border-radius: 25px;"><br>

				  		<label>Phone Number</label>
				  		<input type="text" class="form-control" placeholder="Phone No" name="phonenum" id="phonenum" style="border-radius: 25px;"><br>

				  		<label>E-Mail</label>
				  		<input type="email" class="form-control" placeholder="johndoe@gmail.com" name="email" id="email" style="border-radius: 25px;"><br>

				  		<label>Registered By</label>
				  		<input type="text" class="form-control" placeholder="Parent ID" name="parent" id="parent" style="border-radius: 25px;"><br>

				  		<label>Investment Amount</label>
				  		<input type="text" class="form-control" placeholder="Investment Value" name="investment" id="investment" style="border-radius: 25px;"><br>

				  		<label>Join Date</label>
				  		<input type="date" class="form-control" placeholder="Date Joined" name="created_at" id="created_at" style="border-radius: 25px;"><br>

						<label></label>
						<input class="btn login_btn form-control" type="submit" name="submit" value="Register" style="border-radius: 25px;"><br>

					</form>
				</div>
				<div class="col-lg-4"></div>
			</div>
		</div>
	</section>

	<section class="success-page">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12">
					<center>
						<h4>Successfully Registered...</h4>
					</center>
				</div>
			</div>
		</div>
	</section>

	<section class="unsuccess-page">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-12">
					<center>
						<h4>Failed to Registered...</h4>
					</center>
				</div>
			</div>
		</div>
	</section>

	<div style="padding-top: 50px;"></div>

	<section class="footer">
	
		<div class="container">
	        <div class="row">
	            <div class="col-lg-4"></div>
	            <div class="col-lg-4">
	                <center>
	                   	<h6 style="color:black;">NFY Legacy Systems © 2020. All Rights Reserved</h6>
	                </center>
	            </div>
	            <div class="col-lg-4"></div>
	        </div>
	    </div>

	</section>

</body>
</html>