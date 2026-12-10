<?php 
include('security.php');
include('includes/header.php'); 
?>


 <!-- Main Content -->
      <div class="main-content">
          <div class="section-body">
            <a style="background-color:#FFA500; color: black;" class="btn m-1" onclick="window.print();">Print</a>
            <a href="track_parcel.php" class="btn btn-danger text-white m-1" >Back</a>
									
           
				
            <div style="padding:30px;" id="pass" class="container-fluid">
				<div class="row">
						<br>
							<div style="background-color:#FFA500; color:black;" class="alert ">
							  <h2 class="text-center"><b> MATRIXTRANSIT TRACKING REPORT</b> </h2>
							</div>
							
							</div>
<div class="container mt-3">
            <div class="table-responsive">
			
			 <?php 
							$ref = $_SESSION['ref'];   
													
							$query = "SELECT * FROM register WHERE ref='$ref' ";
							$query_run = mysqli_query($connection, $query);
							foreach($query_run as $row)
							{
						?>
                <table class=" table table-bordered table-striped mytable">
                    <tr style="background:#ddd;color:white;" class="text-light">
                        <td style="color:black;" colspan="2">
							<h5><?php echo $row['ref']; ?></h5>
						</td>
                    </tr>
                    <tr>
                        <td>Sender's Name</td>
                        <td><strong> <?php  echo $row['name']; ?> </strong></td>
                    </tr>
                    <tr>
                        <td>Sender's Contact</td>
                        <td><strong> <?php echo $row['contact']; ?> </strong></td>
                    </tr>
                    <tr>
                        <td>Sender's Address</td>
                        <td><strong> <?php echo $row['address']; ?> </strong></td>
                    </tr>
                    <tr>
                        <td>Receiver Name</td>
                        <td><strong> <?php echo $row['names']; ?> </strong></td>
                    </tr>
                    <tr>
                        <td>Receiver Address</td>
                        <td><strong> <?php echo $row['addresss']; ?> </strong></td>
                    </tr>
                    <tr>
                        <td>Receiver Cantact</td>
                        <td><strong> <?php echo $row['contacts']; ?> </strong></td>
                    </tr>
                    <tr>
                       <td style="color:black; text-align:center; Font-weight:bold;" colspan="2">PACKAGE CONTENT</td>
                    </tr>
                    <tr>
                        <td colspan="2">
							<table style="width:100%;">
								<tr>
									<td>Weight : <?php echo $row['weight']; ?></td>
									<td>Width : <?php echo $row['width']; ?></td>
									<td>Height : <?php echo $row['height']; ?></td>
									<td>Length : <?php echo $row['lenght']; ?></td>
									<td>Price : <?php echo $row['price']; ?></td>
									<td > <?php echo '<img src="upload/'.$row['parcel_img'].'" style="width:100px;height:100px;">' ?> </td>
								</tr>
							</table>
                    </tr>
                    <tr>
                        <td>Package Content</td>
                        <td><strong> <?php echo $row['package_content']; ?> </strong></td>
                    </tr>
                    <tr>
                        <td>Dispatch From</td>
                        <td><strong> <?php echo $row['dispatch_from']; ?> </strong></td>
                    </tr>
                    <tr>
                        <td>Delivery Country</td>
                        <td><strong> <?php echo $row['delivery_country']; ?> </strong></td>
                    </tr>
                    <tr>
                        <td>Delivery Type</td>
                        <td><strong> <?php echo $row['deliver_by']; ?> </strong></td>
                    </tr>
                    <tr>
                        <td>Dispatch Date</td>
                        <td><strong> <?php echo $row['dispatch_date']; ?>  </strong></td>
                    </tr>
                
                    <tr>
                        <td>Arrival Date</td>
                        <td><strong> <?php echo $row['arrival_date']; ?> </strong></td>
                    </tr>
                    <tr>
                        <td>Arrival Status</td>
                        <td><strong> <?php echo $row['status']; ?> </strong></td>
                    </tr>
                 <?php
								}
							?>
					
                </table>
            </div>
			<p>Delivery Progress</p>
            <div class="progress">
                <div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="<?php echo $row['progess_bar'];?>"
                aria-valuemin="0" aria-valuemax="100" style='width:<?php echo $row['progess_bar'];?>%'>
                    <?php echo $row['progess_bar'];?>%
                </div>
            </div>
            <p><b style="text-weight:bold">Note :</b>Your parcel will be deliverd when the delivery Progress bar get to 100%</p>
			<hr>
			
            <br>
            <div class="table-responsive">
			
                <table class="table table-bordered table-striped mytable">
                    <tr style="background:#ddd;">
                        <td style="color:black;" colspan="3">SHIPPING HISTORY</td>
                    </tr>
                   
                    <tr>
                        <th>Details</th>
                        <th>Location</th>
                        <th>Date</th>
                    </tr>
                    <tr>
					<?php 
							$ref = $_SESSION['ref'];   
													
							$query = "SELECT * FROM history WHERE history_id='$ref' ";
							$query_run = mysqli_query($connection, $query);
							foreach($query_run as $row)
							{
						?>
                        <td><strong>  <?php echo $row['status']; ?>  </strong></td>
                        <td><strong>  <?php echo $row['location']; ?>   </strong></td>
                        <td><strong> <?php echo $row['date']; ?>   </strong></td>
                    </tr>
					<?php
								}
							?>
                      	
                </table>
            </div>  

            
        </div>			
							
		
                </div>
	
							
		
                </div>
								
	     </div>
							
						
		  </div>
        </section>
      </div>
      
	  
	  <script>
	  function myfunction(){
		var divText = document.getElementById("pass").outerHTML;;
		var myWindow = window.open('','','width=800,height=100');
		var doc = myWindow.document;
		doc.open();
		doc.write(divText);
		doc.close();
	  }
	  
	  
	  function me(){
		  var mywindow = window.open('', 'PRINT', 'height=400,width=600');

			mywindow.document.write('<html><head><title>' + document.title  + '</title>');
			mywindow.document.write('</head><body >');
			mywindow.document.write('<h1>' + document.title  + '</h1>');
			mywindow.document.write(document.getElementById(elem).innerHTML);
			mywindow.document.write('</body></html>');

			mywindow.document.close(); // necessary for IE >= 10
			mywindow.focus(); // necessary for IE >= 10*/

			mywindow.print();
			mywindow.close();

			return true;
	  }
	  </script>
	  
<?php
	include('includes/scripts.php');

?>
	