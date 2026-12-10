<?php 
include('security.php');
include('includes/header.php'); 
include('includes/admin_nav.php');
?>


<?php
	$limit = 10;
	$page= isset($_GET['page']) ? $_GET['page'] : 1;
	$start = ($page -1) * $limit;
	$result = $connection->query ("SELECT `id`, `name`, `names`, `ref`, `status` FROM `register` WHERE 1 ORDER BY id DESC ");
	$users = $result->fetch_all(MYSQLI_ASSOC);
	
	$result1 = $connection->query("SELECT count(id) AS id FROM register");
	$usersCount = $result1->fetch_all(MYSQLI_ASSOC);
	$total = $usersCount[0]['id'];
	$pages = ceil( $total / $limit  );
	
	$previous = $page - 1;
	if ($page < 1 + 1) $previous = 1 ; else $previous =  $page - 1;
	if ($page > $total - $limit - 1) $next = $total ; else $next =  $page + 1;
?>

    <div class="main-wrapper main-wrapper-1">
    
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="row">
            <div class="col-12">
              <div class="card card-statistic-2">
                <div class="card-stats">
                  <div class="card-stats-title">Parcel's  
                    <div class="dropdown d-inline">
                     
                    </div>
                  </div>
                 
                </div>
                
                <div class="card-wrap">
                 
                  <div class="card-body">
                   
                  </div>
                </div>
              </div>
            </div>
           
            
          </div>
		  
		  
          <div class="row">
		  
            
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
                          <th scope="col">Action</th>
                          <th scope="col">Delete</th>
                          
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
							<form action="edit parcel input.php" method="post">
								<input type="hidden" name="edit_id" value="<?php echo $users['id']; ?>">
								<button  type="submit" name="edit_btn" class="btn btn-icon btn-primary"> <i class="far fa-edit"></i></button>
							</form>
						  </td>
						  <td>
							<form action="code.php" method="post">
							  <input type="hidden" name="delete_id" value="<?php echo $users['id'] ?>">
							  <button type="submit" name="editparceldelete_btn" class="btn btn-icon btn-danger"> <i class="fas fa-times"></i></button>
							</form>
						  </td>
                        </tr>
                      <?php endforeach; ?>
                      </tbody>
                    </table>
                  
                <!--
				<div class="card-body">
                    <nav aria-label="Page navigation example">
                      <ul class="pagination">
                        <li class="page-item"><a class="page-link" href="fund%20user%20account.php?page=<?=   1 ?>"><?php   print("1") ; ?></a></li> 
                        <li class="page-item"><a class="p-19"><?php   print("to") ; ?></a></li>
                        <li class="page-item"><a class="page-link" href="fund%20user%20account.php?page=<?=   $total ?>"><?php   print("$total") ; ?></a></li>
                        <li class="page-item"><a class="page-link" href="fund%20user%20account.php?page=<?= $previous ?>">Previous</a></li>
						<!--
						<?php for($i = 1; $i<= $pages; $i++) : ?>
                        <li class="page-item"><a class="page-link" href="fund%20user%20account.php?page=<?= $i;  ?>"><?= $i; ?> </a></li>
                        <?php endfor; ?>
						--> <!--
                        <li class="page-item"><a class="page-link" href="fund%20user%20account.php?page=<?=   $next ?>">Next</a></li>
						<li class="page-item"><a class="page-link" href="#"><?php   print("$page") ; ?></a></li>
                      </ul>
                    </nav>
              </div>
					-->
                   
                </div>
								
			  </div>
			  
			  
		 </div>
		  
		  
          <div class="row">
         
            </div>
			
          </div>
		  
        </section>
      </div>
	  
	  
<?php
	include('includes/scripts.php');
	include('includes/footer.php');

?>

	  
     