<?php 
include('security.php');

 ?>


<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content=" ">
	<meta name="author" content="Transport quality and excellence to enhance your business">
		<title> Spaxtonexpress - Transport quality and excellence to enhance your business </title>
	<!-- Bootstrap core CSS -->
	<link href="../vendors/bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<!-- Fontawesome CSS -->
	<link href="../css/all.css" rel="stylesheet">
	<!-- Owl Carousel CSS -->
	<link href="../css/owl.carousel.min.css" rel="stylesheet">
	<!-- Custom styles for this template -->
	<link href="../css/style.css" rel="stylesheet">
</head>
<body>
<div class="wrapper-main">
	<!-- Top Bar -->
	<div class="top-bar">
		<div class="container">
			<div class="row">
				<div class="col-lg-6">
					
				</div>
				<div class="col-lg-6">
					<div class="contact-details">
						<ul>
							<li><i class="fas fa-phone fa-rotate-90"></i> +19 146 508 772</li>
							<!--<li><i class="fas fa-map-marker-alt"></i> 8/99 , North khailkoir, NY</li>-->
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-light top-nav">
        <div class="container">
            <a class="navbar-brand" href="index.html">
				<img src="images/logo.png" alt="logo" />
            </a>
            <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
				<span class="fas fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
				<ul class="navbar-nav ml-auto">
					<li class="nav-item">
						<a class="nav-link " href="../index.html">Home</a>
					</li>
					<li class="nav-item">
						<a class="nav-link " href="../services.html">Services</a>
					</li>
					<li class="nav-item">
						<a class="nav-link active" href="tracking.php">Tracking</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="../about.html">About</a>
					</li>
					
					<li class="nav-item">
						<a class="nav-link" href="../contact.html">Contact</a>
					</li>
				</ul>
            </div>
        </div>
    </nav>
	
			
	
	
	<!-- full Title -->
	<div class="full-title">
		<div class="container">
			<!-- Page Heading/Breadcrumbs -->
			<h1 class="mt-4 mb-3"> Tracking</h1>
			<div class="breadcrumb-main">
				<ol class="breadcrumb">
					<li class="breadcrumb-item">
						<a href="..index.html">Home</a>
					</li>
					<li class="breadcrumb-item active"> Tracking </li>
				</ol>
			</div>
		</div>
	</div>

  	
	<div class="container-fluid">
				<div class="row">
				  <div class="col-lg-12">
				
				<div class="col-8 m-auto">
				
					<?php
						if(isset($_SESSION['status']) && $_SESSION['status'] !='') 
						{
							echo '<div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
								  <strong>'.$_SESSION['status'].'</strong> 
								  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								  </button>
								</div>
								';
							unset($_SESSION['status']);
						}
					?>
				</div>	
				
					 <?php 
             
							$id = $_SESSION['username'];   
													
							$query = "SELECT * FROM register WHERE email='$id' ";
							$query_run = mysqli_query($connection, $query);
							foreach($query_run as $row)
							{
						?>
						
							  <br>
							<div class="row">
							
									
							<div class="col-lg-12">
								<div class="card card-outline card-primary">
									<div class="card-body">
									<form action="code.php" method="post">
									
										<div class="d-flex w-100 px-1 py-2 justify-content-center align-items-center">
											<label for="">Enter Tracking ID</label>
											
											
												<div class="input-group col-sm-5">
											
														<input type="search" name="ref" class="form-control" placeholder="Input tracking ID" required>
													
													<div class="input-group-append">
														<button type="submit" name="track_btns"  class="btn btn-icon btn-primary">
															<i class="fa fa-search"></i>
														</button>
												
													</div>
												</div>
											
										</div>
										</form>
									</div>
								</div>
								
							</div>


							
							  	<?php
								}
							?>
							</div>
							</div>
							
							
		
                </div>
			</div>	
			

			<br>
			<br>
			
			
			
     <footer class="footer">
        <div class="container bottom_border">
            <div class="row">
				<div class="col-lg-4 col-md-6 col-sm-6 col">
					<h5 class="headin5_amrc col_white_amrc pt2">About Us</h5>
					<!--headin5_amrc-->
					<p class="mb10">Our Company Has Grown Into A Dynamic Force In Transportation Across The World. 
					Equipped With State-Of-The-Art Technologies, Warehouse Services, Carrier-Partners And Dedicated Employees, 
					CargoTon Will Meet All Of Your Transport Needs.</p>
					
				</div>	
				<div class="col-lg-4 col-md-6 col-sm-6">
					<h5 class="headin5_amrc col_white_amrc pt2">Quick links</h5>
					<!--headin5_amrc-->
					<ul class="footer_ul_amrc">
						<li><a href="../index.html"><i class="fas fa-long-arrow-alt-right"></i>Home</a></li>
						<li><a href="../services.html"><i class="fas fa-long-arrow-alt-right"></i>Services</a></li>
						<li><a href="tracking.php"><i class="fas fa-long-arrow-alt-right"></i>Tracking </a></li>
						<li><a href="../about.html"><i class="fas fa-long-arrow-alt-right"></i>About Us</a></li>
						<li><a href="../ontact.html"><i class="fas fa-long-arrow-alt-right"></i>Contact</a></li>
					</ul>
					<!--footer_ul_amrc ends here-->
				</div>
				
				<div class="col-lg-4 col-md-6 col-sm-6 col">
					<h5 class="headin5_amrc col_white_amrc pt2">About your courier</h5>
					<!--headin5_amrc-->
					<p class="mb10">Your courier is a significant courier and delivery specialist. 
					They offer logistics service and deliver parcels to both individuals and professionals. 
					They offers international shipping.</p>
					
				</div>
		</div>
        <div class="container">
            <p class="copyright text-center">All Rights Reserved. &copy; 2018 <a href="../index.html">Spaxtonexpress </p>
        </div>
    </footer>
	
	
</div>
<!-- Bootstrap core JavaScript -->
<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../js/jquery.appear.js"></script>
<script src="../js/owl.carousel.min.js"></script>
<script src="../js/script.js"></script>
</body>
</html>
