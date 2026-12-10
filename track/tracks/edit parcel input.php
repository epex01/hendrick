<?php 
include('security.php');
include('includes/header.php'); 
include('includes/admin_nav.php');
?>

	  
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
		
          <div class="section-header">
            <h1>Edit Parcel Input</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="user.php">Dashboard</a></div>
              <div class="breadcrumb-item"><a href="edit users balance.php">Edit Parcel Input</a></div>
              <div class="breadcrumb-item"><a href="edit users balance input.php">Edit Parcel Input</a></div>
            </div>
          </div>
						
          <div class="section-body">
            <h2 class="section-title">Edit Parcel Input</h2>

			<div class="col-12 mx-auto col-lg-12">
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
								<!--<input type="text" name="edit_st" value="Approved">-->

								<div class="form-group">
									<label>Sender Name</label>
									<input type="text" name="name" value="<?php echo $row['name'] ?>" class="form-control" placeholder="Enter Sender Name">
								</div>
								
								<div class="form-group">
									<label>Sender Address</label>
									<input type="text" name="address" value="<?php echo $row['address'] ?>" class="form-control" placeholder="Enter Sender Address">
								</div>
								
								<div class="form-group">
									<label>Sender Contact</label>
									<input type="text" name="contact" value="<?php echo $row['contact'] ?>" class="form-control" placeholder="Enter Sender Contact">
								</div>
								
								<div class="form-group">
									<label> Recipient Name </label>
									<input type="text" name="names" value="<?php echo $row['names'] ?>" class="form-control" placeholder="Enter Recipient Name">
								</div>
								
								<div class="form-group">
									<label>Recipient Address</label>
									<input type="text" name="addresss" value="<?php echo $row['addresss'] ?>" class="form-control" placeholder="Enter Recipient Address">
								</div>
								
								<div class="form-group">
									<label>Recipient Contact</label>
									<input type="text" name="contacts" value="<?php echo $row['contacts'] ?>" class="form-control" placeholder="Enter Recipient Contact">
								</div>
								
								<div class="form-group">
									<label>Item Name</label>
									<input type="text" name="name_item" value="<?php echo $row['name_item'] ?>" class="form-control" placeholder="Enter Item Name">
								</div>
								
								<div class="form-group">
									<label>Item Discription</label>
									<input type="text" name="dec_item" value="<?php echo $row['dec_item'] ?>" class="form-control" placeholder="Enter Item Discription">
								</div>
								
								<div class="form-group">
									<label>Item Weight</label>
									<input type="text" name="weight" value="<?php echo $row['weight'] ?>" class="form-control" placeholder="Enter Item Weight">
								</div>
								
								<div class="form-group">
									<label> Item Height</label>
									<input type="text" name="height" value="<?php echo $row['height'] ?>" class="form-control" placeholder="Enter Item Height">
								</div>
								
								<div class="form-group">
									<label>Item Lenght</label>
									<input type="text" name="lenght" value="<?php echo $row['lenght'] ?>" class="form-control" placeholder="Enter Item Lenght">
								</div>
								
								<div class="form-group">
									<label>Item Width</label>
									<input type="text" name="width" value="<?php echo $row['width'] ?>" class="form-control" placeholder="Enter Item Width">
								</div>
								
								<div class="form-group">
									<label>Item Price</label>
									<input type="text" name="price" value="<?php echo $row['price'] ?>" class="form-control" placeholder="Enter Item Price">
								</div>
								
								<div class="form-group">
									<label>Arrival Date</label>
									<input type="text" name="arrival_date" value="<?php echo $row['arrival_date'] ?>" class="form-control" placeholder="Enter Arrival Date">
								</div>
								
								<div class="form-group">
									<label>Arrival Location</label>
									<input type="text" name="arrival_location" value="<?php echo $row['arrival_location'] ?>" class="form-control" placeholder="Enter Arrival Location">
								</div>
								
								<div class="form-group">
									<label>Arrival Status</label>
									<input type="text" name="status" value="<?php echo $row['status'] ?>" class="form-control" placeholder="Enter Status detials">
								</div>
								
								<div class="form-group">
									<label> Transport By</label>
									<input type="text" name="deliver_by" value="<?php echo $row['deliver_by'] ?>" class="form-control" placeholder="Enter Transportation Type">
								</div>
								<a href="admin.php" class="btn btn-danger"> Cancel </a>
								<button type="submit" name="editparcel_btn" class= "btn btn-primary"> Update </button>
								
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
	  
	  
	  
	  
