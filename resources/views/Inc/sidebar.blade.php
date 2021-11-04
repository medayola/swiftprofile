  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar bg-twitter">
    <!-- sidebar-->
    <section class="sidebar position-relative"> 
	  	<div class="multinav">
		  <div class="multinav-scroll" style="height: 97%;">	
			  <!-- sidebar menu-->
			  <ul class="sidebar-menu" data-widget="tree">	
				<li>
				  <a href="{{route('user.dashboard')}}" style="color: #fff;" class="hovers"><i data-feather="home" style="color: #fff;"></i><span class="hovers">Dashboard</span></a>
				</li>
				<li>
				  <a href="{{route('user.packages')}}" class="hovers"><i data-feather="grid" style="color: #fff;"></i><span class="hovers">Packages</span></a>
				</li>

				<li>
				  <a href="{{route('user.cart')}}" class="hovers"><i data-feather="shopping-cart" style="color: #fff;"></i><span class="hovers">Cart</span></a>
				</li>

				<li>
				  <a href="{{route('user.record')}}" class="hovers"><i data-feather="grid" style="color: #fff;"></i><span class="hovers">Record</span></a>
				</li>

				<li>
				  <a href="{{route('user.transactions')}}" class="hovers"><i data-feather="grid" style="color: #fff;"></i><span class="hovers">Transactions</span></a>
				</li>
							  
				<li class="header" style="color: #fff; font-weight: 700;">Components</li>











				<li class="treeview">
				  <a href="#">
					<i data-feather="grid" style="color: #fff;"></i>
					<span class="hovers">Task / Enrollment</span>
					<span class="pull-right-container">
					  <i class="fa fa-angle-right pull-right"></i>
					</span>
				  </a>					
				  <ul class="treeview-menu">					
					<li class="bg-twitter"><a href="tables_simple.html" style="color: #fff;" class="hovers bg-twitter"><i class="icon-Commit" style="color: #fff;"><span class="path1 bg-twitter"></span><span class="path2 bg-twitter"></span></i><span class="hovers">Simple tables</span></a></li>
									
				  </ul>
				</li>


















				<li class="treeview">
				  <a href="#">
					<i data-feather="lock" style="color: #fff;"></i>
					<span class="hovers">Authentication</span>
					<span class="pull-right-container">
					  <i class="fa fa-angle-right pull-right" style="color: #fff;"></i>
					</span>
				  </a>
				  <ul class="treeview-menu">
					<li>
						<a href="{{route('user.profilesettings')}}" target="_blank" class="d-light bg-twitter"><i class="icon-Commit" style="color: #fff;"><span class="path1"></span><span class="path2"></span></i><span class="hovers">Account Settings</span></a>
						<a href="{{route('user.profilesettings')}}" target="_blank" class="d-dark"><i class="icon-Commit" style="color: #fff;"><span class="path1"></span><span class="path2"></span></i><span class="hovers">Account Settings</span></a>
					</li>

					<li>
						<a href="{{route('user.passwordreset')}}" target="_blank" class="d-light bg-twitter"><i class="icon-Commit" style="color: #fff;"><span class="path1"></span><span class="path2"></span></i><span class="hovers">Password Reset</span></a>
						<a href="auth_{{route('user.passwordreset')}}" target="_blank" class="d-dark"><i class="icon-Commit" style="color: #fff;"><span class="path1"></span><span class="path2"></span></i><span class="hovers">Password Reset</span></a>
					</li>
				
				  </ul>
				</li>


				<li>
				  <a href="/" class="hovers"><i data-feather="home" style="color: #fff;"></i><span class="hovers">Main Site</span></a>
				</li>






			  </ul>
		
		  </div>
		</div>
    </section>
  </aside>