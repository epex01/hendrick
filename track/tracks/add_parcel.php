<?php 
include('security.php');
include('includes/header.php'); 
include('includes/admin_nav.php');
?>

	  
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
		
          <div class="section-header">
            <h1>New Parcel</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="user.php">Dashboard</a></div>
              <div class="breadcrumb-item"><a href="#">New Parcel</a></div>
            </div>
          </div>

          <div class="section-body">
           
			  
       <div class="row">
			
			 <div class="col-12 col-md-6 col-lg-10 m-auto">
                <div class="card">
				
				
				
				<h2 class="section-title">Sender Information</h2>
				  <div class="col-8 m-auto">
				
					<?php
						if(isset($_SESSION['success']) && $_SESSION['success'] !='') 
						{
							echo '<div class="alert alert-success alert-dismissible fade show text-center" role="alert">
								  <strong>'.$_SESSION['success'].'</strong> 
								  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								  </button>
								</div>
								';
							unset($_SESSION['success']);
						}
						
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
				
				
				  <form action="code.php" method="POST" enctype="multipart/form-data">
					<div class="form-group p-3">
                      
					  <label>Name </label>
					  <div class="input-group">
                        <input type="text"  name="name" class="form-control currency" required>
                      </div>
					  
					  <label>Address </label>
                      <div class="input-group">
                        <input type="text" name="address" class="form-control currency" required>
                      </div> 
					  
					  <label>Contact # </label>
                      <div class="input-group">
                        <input type="text" name="contact" class="form-control currency" required>
                      </div>
                      
					  
					  <br>
					 <hr>
					 
					 <h2 class="section-title">Recipient Information</h2>
					 
					 
					  <label>Name </label>
					  <div class="input-group">
                        <input type="text"  name="names" class="form-control currency" required>
                      </div>
					  
					  <label>Address </label>
                      <div class="input-group">
                        <input type="text" name="addresss" class="form-control currency" required>
                      </div> 
					  
					  <label>Contact # </label>
                      <div class="input-group">
                        <input type="text" name="contacts" class="form-control currency" required>
                      </div>
                      
                      <label>Email</label>
                      <div class="input-group">
                        <input type="email" name="email" class="form-control currency" required>
                      </div>
					 <br>
					 <hr>
					 
					   <br>
					  <hr>
					 
					  
					  <h2 class="section-title">Parcel Information</h2>
					 
					  <div class="form-row">
						  <div class="form-group col-md-4">
							<label for="inputPassword4">Package Content</label>
							<input type="text" name="package_content" class="form-control" placeholder="Package Content "  required>
						  </div>
						 
						  <div class="form-group col-md-4">
							<label for="inputEmail4">Height</label>
							<input type="text" name="height" class="form-control"  placeholder="Height" required>
						  </div>
						  <div class="form-group col-md-4">
							<label for="inputPassword4">Weight</label>
							<input type="text" name="weight" class="form-control"  placeholder="Weight" required>
						  </div>
                    </div>
					
					  <div class="form-row">
						  <div class="form-group col-md-3">
							<label for="inputEmail4">Lenght</label>
							<input type="text" name="lenght" class="form-control"  placeholder="Lenght" required>
						  </div>
						  <div class="form-group col-md-3">
							<label for="inputPassword4">Width</label>
							<input type="text" name="width" class="form-control"  placeholder="Width" required>
						  </div>
						  <div class="form-group col-md-3">
							<label for="inputEmail4">Transport By</label>
							<input type="text" name="deliver_by" class="form-control"  placeholder="Transport By" required>
						  </div>
						  <div class="form-group col-md-3">
							<label for="inputEmail4">Price</label>
							<input type="text" name="price" class="form-control"  placeholder="Price" required>
						  </div>
						  
                    </div>
					
					  <div class="form-row">
						  <div class="form-group col-md-3">
							<label for="inputEmail4">Dispatch Date</label>
							<input type="text" name="dispatch_date" class="form-control"  placeholder="Dispatch Date" required>
						  </div>
						  <div class="form-group col-md-3">
							<label for="inputEmail4">Dispatch From</label>
							<input type="text" name="dispatch_from" class="form-control"  placeholder="Dispatch From " required>
						  </div>
						  <div class="form-group col-md-3">
							<label for="inputEmail4">Delivery Country</label>
							<input type="text" name="delivery_country" class="form-control"  placeholder="Delivery Country" required>
						  </div>
						  <div class="form-group col-md-3">
							<label for="inputEmail4">Arrival Status</label>
							<input type="text" name="status" class="form-control"  placeholder="Arrival Status" required>
						  </div>
						  <div class="form-group col-md-3">
							<label for="inputEmail4">Arrival Location</label>
							<input type="text" name="arrival_location" class="form-control"  placeholder="Arrival Location " required>
						  </div>
						  <div class="form-group col-md-3">
							<label for="inputEmail4">Arrival Date</label>
							<input type="text" name="arrival_date" class="form-control"  placeholder="Arrival Date" required>
						  </div>
						  
						  
                    </div>
					  
					  <hr>
					  <br>
					  
					  <label> Upload Parcel Picture </label>
					  <input type="file" name="faculty_image" id="faculty_image" class="form-control" required>
					  <br>
					  
					  <button type="submit" name="add_parcel" class="btn btn-primary btn-block">Add Items</button>
				</div>
					
					 
					 <br>
			    </form>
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
	  
	  
	  
	  
