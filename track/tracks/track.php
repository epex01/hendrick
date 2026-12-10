<?php 

include('security.php');
include('includes/header.php'); 
include('includes/admin_nav.php');
?>


 <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1>Track Parcel's</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
              <div class="breadcrumb-item">Track Parcel's</div>
            </div>
          </div>
          <div class="section-body">
           				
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
														<button type="submit" name="track_btn"  class="btn btn-icon btn-primary">
															<i class="fa fa-search"></i>
														</button>
												
													</div>
												</div>
											
										</div>
										</form>
									</div>
								</div>
								
							</div>


							
							</div>
							</div>
							
							
		
                </div>
			</div>	
			
			
								
	     </div>
							
						
		  </div>
		  
        </section>
      </div>
      

<?php
	include('includes/scripts.php');
	include('includes/footer.php');

?>
	