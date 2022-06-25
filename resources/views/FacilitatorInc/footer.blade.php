
   <footer class="main-footer">
    <div class="pull-right d-none d-sm-inline-block">
        <ul class="nav nav-primary nav-dotted nav-dot-separated justify-content-center justify-content-md-end">
		  <li class="nav-item">
		<!-- 	<a class="nav-link" href="#" target="_blank">Purchase Now</a> -->
		  </li>
		</ul>
    </div>
	&copy; 2021 - <script>document.write(new Date().getFullYear())</script> <a href="javascript:void(0);">SwiftProfile</a>. All Rights Reserved.
  </footer>
  <!-- Side panel --> 
  <!-- quick_user_toggle -->
  <div class="modal modal-right fade" id="quick_user_toggle" tabindex="-1">
	  <div class="modal-dialog">
		<div class="modal-content slim-scroll3">
		  <div class="modal-body p-30 bg-white">
			<div class="d-flex align-items-center justify-content-between pb-30">
				<h4 class="m-0">{{auth()->guard('facilitator')->user()->type}} Account
				<small class="text-fade fs-12 ms-5">Swiftprofile</small></h4>
				<a href="#" class="btn btn-icon btn-danger-light btn-sm no-shadow" data-bs-dismiss="modal">
					<span class="fa fa-close"></span>
				</a>
			</div>
            <div>
                <div class="d-flex flex-row">
      <div class=""><img src="/images/avatar/{{auth()->guard('facilitator')->user()->avatar}}" alt="user" class="rounded bg-danger-light w-150" width="100"></div>
                    <div class="ps-20">
                        <h5 class="mb-0">{{auth()->guard('facilitator')->user()->name}}</h5>
                        <p class="my-5 text-fade">{{auth()->guard('facilitator')->user()->job_title}}</p>
                        <a href="javascript:void(0);"><span class="icon-Mail-notification me-5 text-success"><span class="path1"></span><span class="path2"></span></span> {{auth()->guard('facilitator')->user()->email}}</a>
                        <a class="btn btn-success-light btn-sm mt-5" href="{{ route('facilitator.logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();" ><i class="ti-sign-out"></i> Logout
                                                {{csrf_field()}}
                                                        <form id="logout-form" action="{{ route('facilitator.logout') }}" method="POST" style="display: none;">
                                          {{csrf_field()}}
                                        </form>
                                            </a>
                    
                    </div>
                </div>
			</div>
              <div class="dropdown-divider my-30"></div>
              <div>
                <div class="d-flex align-items-center mb-30">
                    <div class="me-15 bg-primary-light h-50 w-50 l-h-60 rounded text-center">
                          <span class="icon-Library fs-24"><span class="path1"></span><span class="path2"></span></span>
                    </div>
                    <div class="d-flex flex-column fw-500">
                        <a href="{{route('facilitator.account.profile')}}" class="text-dark hover-primary mb-1 fs-16">My Profile</a>
                        <span class="text-fade">Account settings and more</span>
                    </div>
                </div>
           <!--      <div class="d-flex align-items-center mb-30">
                    <div class="me-15 bg-danger-light h-50 w-50 l-h-60 rounded text-center">
                        <span class="icon-Group-chat fs-24"><span class="path1"></span><span class="path2"></span></span>
                    </div>
                    <div class="d-flex flex-column fw-500">
                        <a href="javascript:void(0);" class="text-dark hover-danger mb-1 fs-16">My Messages</a>
                        <span class="text-fade">Inbox and tasks</span>
                    </div>
                </div> -->
                <div class="d-flex align-items-center mb-30">
                    <div class="me-15 bg-success-light h-50 w-50 l-h-60 rounded text-center">
                        <span class="icon-Write fs-24"><span class="path1"></span><span class="path2"></span></span>
                    </div>
                    <div class="d-flex flex-column fw-500">
                        <a href="{{route('facilitator.account.settings')}}" class="text-dark hover-success mb-1 fs-16">Settings</a>
                        <span class="text-fade">Accout Settings</span>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-30">
                    <div class="me-15 bg-info-light h-50 w-50 l-h-60 rounded text-center">
                        <span class="ti-lock fs-24"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></span>
                    </div>
                    <div class="d-flex flex-column fw-500">
                        <a href="{{route('facilitator.account.passwordsettings')}}" class="text-dark hover-info mb-1 fs-16">Password Reset</a>
                        <span class="text-fade">change password</span>
                    </div>
                </div>
              </div>
          <!--     <div class="dropdown-divider my-30"></div> -->

		  </div>
		</div>
	  </div>
  </div>
  <!-- /quick_user_toggle --> 
    


  
	
	
	
