<?php 
include('security.php');
include('includes/header.php'); 
include('includes/admin_nav.php');
?>

<?php
	$limit = 10;
	$page= isset($_GET['page']) ? $_GET['page'] : 1;
	$start = ($page -1) * $limit;
	$result = $connection->query ("SELECT `id`, `history_id`, `date`, `status`, `location` FROM `history` WHERE 1 ORDER BY id DESC ");
	$users = $result->fetch_all(MYSQLI_ASSOC);
	
	$result1 = $connection->query("SELECT count(id) AS id FROM history");
	$usersCount = $result1->fetch_all(MYSQLI_ASSOC);
	$total = $usersCount[0]['id'];
	$pages = ceil( $total / $limit  );
	
	$previous = $page - 1;
	if ($page < 1 + 1) $previous = 1 ; else $previous =  $page - 1;
	if ($page > $total - $limit - 1) $next = $total ; else $next =  $page + 1;
?>
	  
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
		
          <div class="section-header">
            <h1>History</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="admin.php">Dashboard</a></div>
              <div class="breadcrumb-item"><a href="edit history input.php">History</a></div>
              
            </div>
          </div>
						
          <div class="section-body">
		  <?php
	
					if(isset($_POST['edit_btn']))
					{
			?>			
            <h2 class="section-title">Add History</h2>

			<div class="col-12 mx-auto col-lg-8 m-auto">
				<?php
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
									<input type="text" name="arrival_location" class="form-control" placeholder="Enter Arrival Location">
									<input type="hidden" name="refs" value="<?php echo $row['ref'] ?>" class="form-control">
								</div>
								
								<div class="form-group">
									<label>Arrival Date/Time</label>
									<input type="text" name="arrival_date" class="form-control" placeholder="Enter Arrival Date/Time">
								</div>
								
								<div class="form-group">
									<label>Email</label>
									<input type="email" name="email" class="form-control" placeholder="Enter reciever  email" value="<?php echo $row['email'] ?>" required>
								</div>
								
								<div class="form-group">
									<label>Status </label>
									<input type="text" name="statuss" class="form-control" placeholder="Enter Status">
								</div>
							
								<a href="edit history input.php" class="btn btn-danger"> Cancel </a>
								<button type="submit" name="add_history" class= "btn btn-primary"> Update </button>
								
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
	  
	  
	  
	  
