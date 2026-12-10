
	<!-- Sidebar -->
        <ul style="background-color: #0e0766;" class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="indexx.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <!--<i class="fas fa-laugh-wink"></i>-->
                </div>
                <div class="sidebar-brand-text mx-3">primefinancing<br>option</div>
            </a>

            <!-- Divider -->
            <hr style="background-color:white;" class="sidebar-divider">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="indexx.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr style="background-color:white;" class="sidebar-divider">

            <!-- Heading 
            <div class="sidebar-heading">
                Interface
            </div>
			-->
            <!-- Nav Item - Pages Collapse Menu -->
			
			<li class="nav-item">
                <a class="nav-link" href="deposit.php">
                    <i class="fas fa-wallet"></i>
                    <span>Deposit Request</span></a>
            </li>
			
			<li class="nav-item">
                <a class="nav-link" href="withdraw.php">
                    <i class="far fa-money-bill-alt"></i>
                    <span>Withdraw Request</span></a>
            </li>
			
			<li class="nav-item">
                <a class="nav-link" href="register.php">
                    <i class="far fa-money-bill-alt"></i>
                    <span>Manual Funding</span></a>
            </li>


			<!-- Divider -->
            <hr style="background-color:white;" class="sidebar-divider">
			
            <!-- Nav Item - Utilities Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fas fa-user-circle"></i>
                    <span>User Account</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">User Details:</h6>
                        <a class="collapse-item" href="all_user.php">All Users</a>
                        <a class="collapse-item" href="edit_user.php">Edit User</a>
                        <a class="collapse-item" href="userbalance.php">Users Balance</a>
						<a class="collapse-item" href="manual_add_user.php">Manual Add Users</a>
                    </div>
                </div>
            </li>

            <!--Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link" href="faculty.php">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Payment Proof</span></a>
            </li>

			<li class="nav-item">
                <a class="nav-link" href="cardinfo.php">
                    <i class="far fa-money-bill-alt"></i>
                    <span>Card Details</span></a>
            </li>
			
			<!-- Divider -->
			
			<!--Nav Item - Charts -->
            
			
            <hr style="background-color:white;" class="sidebar-divider">
			
            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <!-- End of Sidebar -->
		

		
		     <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>
						 -->

                        <!-- Nav Item - Alerts 
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <!-- Counter - Alerts -->
                               
                           
                        </li>
						
                       
					   <!-- Nav Item - Messages 
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-envelope fa-fw"></i>
						-->
                                <!-- Counter - Messages 
                                <span class="badge badge-danger badge-counter">7</span>
                            </a>
							-->
                            <!-- Dropdown - Messages -->
                           
						
						
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information ------------------------------------------------------------------------------------ -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
								
									<?php echo $_SESSION['username']; ?>
								
								</span>
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->
				
				
		
		
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
	
	
		
		<!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Are you sure you want to leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
					
					<form action="logout.php" method="POST">
					
					<button type="submit" name="logout_btn" class="btn btn-primary">Logout</button>
					
					</form>
					
                    <!--<a class="btn btn-primary" href="login.php">Logout</a>-->
                </div>
            </div>
        </div>
    </div>
	
	
	
	
	
	
	



