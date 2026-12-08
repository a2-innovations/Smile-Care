<?php
session_start();
error_reporting(0);
include('include/config.php');
if(strlen($_SESSION['id']==0)) {
 header('location:logout.php');
  } else{


?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title> Admin  | Dashboard</title>





	




















		
		<link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
		<link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
		<link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
		<link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
		<link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">
		<link rel="stylesheet" href="assets/css/styles.css">
		<link rel="stylesheet" href="assets/css/plugins.css">
		<link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
		  <!-- Customized Bootstrap Stylesheet -->
		  <link href="css/bootstrap.min.css" rel="stylesheet">

<!-- Template Stylesheet -->
<link href="css/style.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">
<link href="assets/css/dashboard.css?v=20261206" rel="stylesheet">
	


	</head>
	<body class="admin-dashboard">
		<div id="app">		
<?php include('include/sidebar.php');?>
			<div class="app-content">
				
						<?php include('include/header.php');?>
						
				<!-- end: TOP NAVBAR -->
			 <div class="main-content bg-white" > 

					<div class="wrap-content container" id="container">
						<!-- start: PAGE TITLE -->
						<section id="page-title">
							<div class="row">
								<div class="col-sm-8">
									<p class="dashboard-eyebrow">Clinic overview</p>
									<h1 class="mainTitle">Welcome back, Admin</h1>
									<p class="dashboard-subtitle">Here is what is happening with SmileCare today.</p>
								</div>
								<div class="col-sm-4 dashboard-date">
									<span><i class="fa fa-calendar-o"></i> <?php echo date('l, F j'); ?></span>
								</div>
							</div>
						</section>
						<!-- end: PAGE TITLE -->
						<!-- start: BASIC EXAMPLE -->
							<div class="container-fluid container-fullw bg-white">
							<div class="row dashboard-card-grid">
								<div class="col-sm-6 col-md-3">
									<a class="dashboard-stat-card users-card" href="manage-users.php">
										<div class="stat-icon"><i class="ti-user"></i></div>
										<div class="stat-content">
											<span class="stat-label">Registered users</span>
											<strong class="stat-value"><?php $result = mysqli_query($con,"SELECT * FROM users "); $num_rows = mysqli_num_rows($result); echo htmlentities($num_rows); ?></strong>
											<span class="stat-action">Manage users <i class="ti-arrow-right"></i></span>
										</div>
									</a>
								</div>
								<div class="col-sm-6 col-md-3">
									<a class="dashboard-stat-card doctors-card" href="manage-doctors.php">
										<div class="stat-icon"><i class="ti-medall"></i></div>
										<div class="stat-content">
											<span class="stat-label">Clinical doctors</span>
											<strong class="stat-value"><?php $result1 = mysqli_query($con,"SELECT * FROM doctors "); $num_rows1 = mysqli_num_rows($result1); echo htmlentities($num_rows1); ?></strong>
											<span class="stat-action">Manage doctors <i class="ti-arrow-right"></i></span>
										</div>
									</a>
								</div>
								<div class="col-sm-6 col-md-3">
									<a class="dashboard-stat-card appointments-card" href="appointment-history.php">
										<div class="stat-icon"><i class="ti-calendar"></i></div>
										<div class="stat-content">
											<span class="stat-label">Appointments</span>
											<strong class="stat-value"><?php $sql = mysqli_query($con,"SELECT * FROM appointment"); $num_rows2 = mysqli_num_rows($sql); echo htmlentities($num_rows2); ?></strong>
											<span class="stat-action">View schedule <i class="ti-arrow-right"></i></span>
										</div>
									</a>
								</div>
								<div class="col-sm-6 col-md-3">
									<a class="dashboard-stat-card patients-card" href="manage-patient.php">
										<div class="stat-icon"><i class="ti-heart"></i></div>
										<div class="stat-content">
											<span class="stat-label">Patient records</span>
											<strong class="stat-value"><?php $result = mysqli_query($con,"SELECT * FROM tblpatient "); $num_rows = mysqli_num_rows($result); echo htmlentities($num_rows); ?></strong>
											<span class="stat-action">Manage patients <i class="ti-arrow-right"></i></span>
										</div>
									</a>
								</div>
							</div>
						</div>
			
					
					
						
						
					
						<!-- end: SELECT BOXES -->
						
					</div>
				</div>
			</div>
			<!-- start: FOOTER -->
	<?php include('include/footer.php');?>
			<!-- end: FOOTER -->
		
			<!-- start: SETTINGS -->
	<?php include('include/setting.php');?>
		
			<!-- end: SETTINGS -->
		</div>
		<!-- start: MAIN JAVASCRIPTS -->
		<script src="vendor/jquery/jquery.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="vendor/modernizr/modernizr.js"></script>
		<script src="vendor/jquery-cookie/jquery.cookie.js"></script>
		<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
		<script src="vendor/switchery/switchery.min.js"></script>
		<!-- end: MAIN JAVASCRIPTS -->
		<!-- start: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
		<script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
		<script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
		<script src="vendor/autosize/autosize.min.js"></script>
		<script src="vendor/selectFx/classie.js"></script>
		<script src="vendor/selectFx/selectFx.js"></script>
		<script src="vendor/select2/select2.min.js"></script>
		<script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
		<script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
		<!-- end: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
		<!-- start: CLIP-TWO JAVASCRIPTS -->
		<script src="assets/js/main.js"></script>
		<!-- start: JavaScript Event Handlers for this page -->
		<script src="assets/js/form-elements.js"></script>
		<script>
			jQuery(document).ready(function() {
				Main.init();
				FormElements.init();
			});
		</script>
		<!-- end: JavaScript Event Handlers for this page -->
		<!-- end: CLIP-TWO JAVASCRIPTS -->
	</body>
</html>
<?php } ?>
