<?php 
include('security.php');
include('includes/header.php'); 
include('includes/admin_nav.php');
?>

<?php
	

?>
	  
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
		
          <div class="section-header">
            <h1>Edit Parcel Input</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="admin.php">Dashboard</a></div>
              <div class="breadcrumb-item"><a href="edit Parcel inputs.php">Edit Parcel Input</a></div>
              
            </div>
          </div>
						
          <div class="section-body">
            <h2 class="section-title">Edit Parcel Input</h2>

			<div class="col-12 mx-auto col-lg-8 m-auto">
				<?php
	
					if(isset($_POST['edit_btn']))
					{
						$id = $_POST['edit_id'];
						
						$query = "SELECT * FROM register WHERE id='$id' ";
						$query_run = mysqli_query($connection, $query);
						
						foreach($query_run as $row)
						{
							?>
						
							<form class="user" action="code.php" method="POST" >
							
								<input type="hidden" name="edit_id" value="<?php echo $row['id'] ?>">
							
								<div class="form-group">
									<label>Arrival Location</label>
									<input type="text" name="arrival_location" value="<?php echo $row['arrival_location'] ?>" class="form-control" placeholder="Enter Arrival Location">
								</div>
								
								<div class="form-group">
									<label>Arrival Date/Time</label>
									<input type="text" name="arrival_date" value="<?php echo $row['arrival_date'] ?>" class="form-control" placeholder="Enter Arrival Date/Time">
								</div>
								
								<div class="form-group">
									<label>Status </label>
									<input type="text" name="status" value="<?php echo $row['status'] ?>" class="form-control" placeholder="Enter Status">
								</div>
								
								<div class="form-group">
									<label>Additional Payment </label>
									<input type="text" name="prices" value="<?php echo $row['price'] ?>" class="form-control" placeholder="Enter Additional Payment">
								</div>
								
								<div class="form-group">
									<label>Progress Bar</label>
									<select class="form-control" name="progess_bar" id="progess_bar">
									    <option value="<?php echo $row['progess_bar'] ?>"> <?php echo $row['progess_bar'] ?></option>
									    <option value="registered">Registered</option>
									    <option value="picked_up">Picked Up</option>
									    <option value="on_the_way">On The Way</option>
									    <option value="delivered">Delivered</option>
									</select>
									
								</div>
								
								<a href="update_parcel.php" class="btn btn-danger"> Cancel </a>
								<button type="submit" name="editparceldetail_btn" class= "btn btn-primary"> Update </button>
								
							</form>
		
					<?php
						} 
					}
					?>				
			 </div>
			  
          </div>
			
        </section>
      </div>
	  
	  


	  <?php
	include('includes/scripts.php');
	include('includes/footer.php');

?>
	  
	  
	  
	  
