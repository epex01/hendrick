<?php 
include('security.php');
include('includes/header.php'); 
include('includes/admin_nav.php');
?>

<?php
	$limit = 10;
	$page= isset($_GET['page']) ? $_GET['page'] : 1;
	$start = ($page -1) * $limit;
	$result = $connection->query ("SELECT `id`, `email`, `usertype`, `password`, 
	`name`, `address`, `contact`, `names`, `addresss`, `contacts`, `name_item`, `dec_item`, 
	`weight`, `height`, `lenght`, `width`, `price`, `arrival_location`, `ref`, `status`, `date`, 
	`deliver_by`, `arrival_date`, `branch`, `progess_bar` FROM `register` WHERE  1 ORDER BY id DESC ");
	$users = $result->fetch_all(MYSQLI_ASSOC);
	
	$result1 = $connection->query("SELECT count(id) AS id FROM register");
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
            <h1>Update Parcel</h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="admin.php">Dashboard</a></div>
              <div class="breadcrumb-item"><a href="#">Update Parcel</a></div>
            </div>
          </div>
						
          <div class="section-body">
            <h2 class="section-title">Update Parcel</h2>

			<div class="col-12 mx-auto col-lg-12">
			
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
                <div class="card table-responsive">
                  
                    <table class="table">
                      <thead>
                        <tr>
                          <th scope="col">Reference Number</th>
                          <th scope="col">Sender Name</th>
                          <th scope="col">Recipient Name</th>
                          <th scope="col">Status</th>
                          <th scope="col">Update</th>
                          <th scope="col">Add Histoty</th>
                          
                        </tr>
                      </thead>
                      <tbody>
					   <?php foreach($users as $users) : ?> 
                        <tr>
                          <td><?= $users['ref']?></td>
                          <td><?= $users['name']?></td>
                          <td><?= $users['names']?></td>
                          <td><?= $users['status']?></td>
                          <td>
							<form action="edit Parcel inputs.php" method="post">
								<input type="hidden" name="edit_id" value="<?php echo $users['id']; ?>">
								<button  type="submit" name="edit_btn" class="btn btn-icon btn-info"> <i class="far fa-edit"></i></button>
							</form>
						  </td>
						  <td>
							<form action="updatehistory.php" method="post">
								<input type="hidden" name="edit_id" value="<?php echo $users['id']; ?>">
								<button  type="submit" name="edit_btn" class="btn btn-icon btn-primary"> <i class="fa fa-plus"></i></button>
							</form>
						  </td>
                          
                        </tr>
                      <?php endforeach; ?>
                      </tbody>
                    </table>
                
                </div>
								
			  </div>
			  
			  

            </div>
			
			
         
        </section>
      </div>
	  
	

<?php
	include('includes/scripts.php');
	include('includes/footer.php');
?>



 <script src="assets/modules/datatables/Select-1.2.4/js/dataTables.select.min.js"></script>
	  
	  
	  
