
  
  <div class="navbar-bg"></div>
      <nav class="navbar navbar-expand-lg main-navbar">
        <form class="form-inline mr-auto">
          <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
            <li><a href="#" data-toggle="search" class="nav-link nav-link-lg d-sm-none"><i class="fas fa-search"></i></a></li>
          </ul>
		  
        </form>
        <ul class="navbar-nav navbar-right">
		  
          <li class="dropdown"><a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
            <img alt="image" src="assets/img/avatar/avatar-1.png" class="rounded-circle mr-1">
            <div class="d-sm-none d-lg-inline-block"> <?php echo $_SESSION['username']; ?> </div></a>
            <div class="dropdown-menu dropdown-menu-right">
              
              <div class="dropdown-divider"></div>
              <a href="logout.php" class="dropdown-item has-icon text-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
              </a>
            </div>
          </li>
        </ul>
      </nav>
	  
	  
      <div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="admin.php">A.P.S</a>
          </div>
          <div class="sidebar-brand sidebar-brand-sm">
            <a href="user.php">A</a>
          </div>
          <ul class="sidebar-menu">
            <li class="menu-header">Dashboard</li>
            <li class="dropdown active">
              <a href="admin.php" ><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
              
            </li>
            <li class="menu-header">Admin</li>
            <li><a class="nav-link" href="add_parcel.php"><i class="far fa-credit-card"></i> <span>Add Parcel's</span></a></li>
            <li><a class="nav-link" href="update_parcel.php"><i class="far fa-money-bill-alt"></i> <span>Update Parcel's</span></a></li>
			<li><a class="nav-link" href="track.php"><i class="far fa-money-bill-alt"></i> <span>Track Parcel's</span></a></li>
			
			
          </ul>

                  </aside>
      </div>
	  
