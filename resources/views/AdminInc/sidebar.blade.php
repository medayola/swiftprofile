  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
      <!-- sidebar-->
      <section class="sidebar position-relative">
          <div class="multinav">
              <div class="multinav-scroll" style="height: 97%;">
                  <!-- sidebar menu-->
                  <ul class="sidebar-menu" data-widget="tree">
                      <li>
                          <a href="{{route('admin.dashboard')}}"><i data-feather="home"></i><span>Dashboard</span></a>
                      </li>

                      <li>
                          <a href="{{route('admin.user.list')}}" class="hovers"><i data-feather="users"></i><span
                                  class="hovers">Users</span></a>
                      </li>

                      <li>
                          <a href="{{route('admin.user.packages.record')}}" class="hovers"><i
                                  data-feather="book"></i><span class="hovers">Record</span></a>
                      </li>

                      <li>
                          <a href="{{route('admin.freebrints')}}" class="hovers"><i data-feather="book"></i><span
                                  class="hovers">Free Registrations</span></a>
                      </li>

                      <li>
                          <a href="{{route('admin.interviewprep')}}" class="hovers"><i data-feather="book"></i><span
                                  class="hovers">Interview Prep</span></a>
                      </li>

                      <li>
                          <a href="{{route('admin.consultation.view')}}" class="hovers"><i
                                  data-feather="user-plus"></i><span class="hovers">Consultation</span></a>
                      </li>

                      <li>
                          <a href="{{route('admin.consultation.consulted')}}" class="hovers"><i
                                  data-feather="user-check"></i><span class="hovers">Consulted</span></a>
                      </li>

                      <li>
                          <a href="/admin/task/mytask" class="hovers"><i data-feather="bookmark"></i><span
                                  class="hovers">My Task</span></a>
                      </li>

                      <li>
                          <a href="/admin/cohort/assign" class="hovers"><i data-feather="list"></i><span
                                  class="hovers">Cohort Duty</span></a>
                      </li>



                      @if(auth()->guard('admin')->user()->type == 'Admin')

                      <li>
                          <a href="{{route('admin.manualpayment.create')}}" class="hovers"><i
                                  data-feather="shopping-bag"></i><span class="hovers">Create Manual Payment</span></a>
                      </li>

                      @endif


                      @if(auth()->guard('admin')->user()->type == 'Admin')
                      <li>
                          <a href="{{route('admin.backend.user.index')}}" class="hovers"><i
                                  data-feather="user-plus"></i><span class="hovers">Backend Users</span></a>
                      </li>
                      @endif

                      <li>
                          <a href="{{route('admin.jobber.index')}}" class="hovers"><i data-feather="briefcase"></i><span
                                  class="hovers">Jobbers</span></a>
                      </li>

                      <!-- 	<li>
				  <a href="mailbox.html"><i data-feather="mail"></i><span>Mailbox</span></a>
				</li>
				<li>
				  <a href="extra_calendar.html"><i data-feather="command"></i><span>Calendar</span></a>
				</li>
				<li>
				  <a href="contact_app_chat.html"><i data-feather="message-circle"></i><span>Group chats</span></a>
				</li> -->
                      <li class="header">System</li>


                      <li class="treeview">
                          <a href="#">
                              <i data-feather="hash"></i>
                              <span class="">Ads</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.ads.create')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Create</span></a>
                                  <a href="{{route('admin.ads.create')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.ads.view')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                                  <a href="{{route('admin.ads.view')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                              </li>

                          </ul>
                      </li>


                      <li class="treeview">
                          <a href="#">
                              <i data-feather="trello"></i>
                              <span class="">Facilitator</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.facilitator.account.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create Account</span></a>
                                  <a href="{{route('admin.facilitator.account.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create Account</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.facilitator.account.index')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> Accounts</span></a>
                                  <a href="{{route('admin.facilitator.account.index')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> Accounts</span></a>
                              </li>

                              <hr>

                              <li>
                                  <a href="{{route('admin.facilitator.cohort.assign')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Assign a Cohort</span></a>
                                  <a href="{{route('admin.facilitator.cohort.assign')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Assign a Cohort</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.facilitator.assigned.cohort')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> Assigned Cohorts</span></a>
                                  <a href="{{route('admin.facilitator.assigned.cohort')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> Assigned Cohorts</span></a>
                              </li>

                              <hr>


                              <li>
                                  <a href="{{route('admin.facilitator.cohort.transactions')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> Transaction History</span></a>
                                  <a href="{{route('admin.facilitator.cohort.transactions')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> Transaction History</span></a>
                              </li>

                          </ul>
                      </li>


                      <li class="treeview">
                          <a href="#">
                              <i data-feather="users"></i>
                              <span class="">TRTG</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.trtg.event')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Event</span></a>
                                  <a href="{{route('admin.trtg.event')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Event</span></a>
                              </li>

                              <li>
                                  <a href="#" class="d-light"><i class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> </span></a>
                                  <a href="#" class="d-dark"><i class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> </span></a>
                              </li>

                          </ul>
                      </li>


                      @if(auth()->guard('admin')->user()->type == 'Admin')

                      <li class="treeview">
                          <a href="#">
                              <i data-feather="cpu"></i>
                              <span class="">Task Controller</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.task.create')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Create</span></a>
                                  <a href="{{route('admin.task.create')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.task.index')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Assigned</span></a>
                                  <a href="{{route('admin.task.index')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Assigned</span></a>
                              </li>


                              <li>
                                  <a href="{{route('admin.task.overall')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Overall</span></a>
                                  <a href="{{route('admin.task.overall')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Overall</span></a>
                              </li>



                          </ul>
                      </li>


                      @elseif(auth()->guard('admin')->user()->type == 'OPS LEAD')


                      <li class="treeview">
                          <a href="#">
                              <i data-feather="cpu"></i>
                              <span class="">Task Controller</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.task.create')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Create</span></a>
                                  <a href="{{route('admin.task.create')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.task.index')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Assigned</span></a>
                                  <a href="{{route('admin.task.index')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Assigned</span></a>
                              </li>


                              <li>
                                  <a href="{{route('admin.task.overall')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Overall</span></a>
                                  <a href="{{route('admin.task.overall')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Overall</span></a>
                              </li>



                          </ul>
                      </li>



                      @elseif(auth()->guard('admin')->user()->type == 'GMHR LEAD')


                      <li class="treeview">
                          <a href="#">
                              <i data-feather="cpu"></i>
                              <span class="">Task Controller</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.task.create')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Create</span></a>
                                  <a href="{{route('admin.task.create')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.task.index')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Assigned</span></a>
                                  <a href="{{route('admin.task.index')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Assigned</span></a>
                              </li>


                              <li>
                                  <a href="{{route('admin.task.overall')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Overall</span></a>
                                  <a href="{{route('admin.task.overall')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Overall</span></a>
                              </li>



                          </ul>
                      </li>

                      @else


                      @endif



                      <li class="treeview">
                          <a href="#">
                              <i data-feather="command"></i>
                              <span class="">Categories</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              @if(auth()->guard('admin')->user()->type == 'Admin')
                              <li>
                                  <a href="{{route('admin.category.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.category.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                              </li>
                              @endif

                              <li>
                                  <a href="{{route('admin.category.view')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                                  <a href="{{route('admin.category.view')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                              </li>

                          </ul>
                      </li>



                      <li class="treeview">
                          <a href="#">
                              <i data-feather="package"></i>
                              <span class="">Packages</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.package.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.package.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.package.view')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                                  <a href="{{route('admin.package.view')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                              </li>

                          </ul>
                      </li>


                      <li class="treeview">
                          <a href="#">
                              <i data-feather="cpu"></i>
                              <span class="">Content Overview</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.contentoverview.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.contentoverview.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.contentoverview.view')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                                  <a href="{{route('admin.contentoverview.view')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                              </li>

                          </ul>
                      </li>





                      <li class="treeview">
                          <a href="#">
                              <i data-feather="box"></i>
                              <span class="">Brint Controller</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.brint.videoupload')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Alt Video Uploader</span></a>
                                  <a href="{{route('admin.brint.videoupload')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Alt Video Uploader</span></a>

                              </li>

                              <li>
                                  <a href="{{route('admin.brint.videoupload.file')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Upload Video File</span></a>
                                  <a href="{{route('admin.brint.videoupload.file')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Upload Video File</span></a>

                              </li>

                              <li>
                                  <a href="{{route('admin.brint.uploadedvideos')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View Uploaded Videos</span></a>
                                  <a href="{{route('admin.brint.uploadedvideos')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View Uploaded Videos</span></a>

                              </li>

                              <li>
                                  <a href="{{route('admin.brint.allpackages')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Brint Packages</span></a>
                                  <a href="{{route('admin.brint.allpackages')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Brint Packages</span></a>

                              </li>



                              <li>
                                  <a href="{{route('admin.badge.index')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Badges</span></a>
                                  <a href="{{route('admin.badge.index')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Badges</span></a>

                              </li>







                          </ul>
                      </li>





                      <li class="treeview">
                          <a href="#">
                              <i data-feather="box"></i>
                              <span class="">Resume Controller
                                  <!-- <sup style="color: red; font-weight: 700;">new</sup> -->
                              </span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">


                              <li>
                                  <a href="{{route('admin.resume.controller.index')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Resume Packages</span></a>
                                  <a href="{{route('admin.resume.controller.index')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Resume Packages</span></a>

                              </li>

                              <li>
                                  <a href="" class="d-light"><i class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> </span></a>
                                  <a href="" class="d-dark"><i class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> </span></a>

                              </li>

                              <li>
                                  <a href="" class="d-light"><i class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> </span></a>
                                  <a href="" class="d-dark"><i class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> </span></a>

                              </li>



                          </ul>
                      </li>




                      <li class="treeview">
                          <a href="#">
                              <i data-feather="box"></i>
                              <span class="">Placement Controller
                                  <!-- <sup style="color: red; font-weight: 700;">new</sup> -->
                              </span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">


                              <li>
                                  <a href="{{route('admin.placement.index')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Placement</span></a>
                                  <a href="{{route('admin.placement.index')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Placement</span></a>

                              </li>

                              <li>
                                  <a href="{{route('admin.company.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> Create Company</span></a>
                                  <a href="{{route('admin.company.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">
                                          Create Company </span></a>

                              </li>

                              <li>
                                  <a href="{{route('admin.company.index')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> Company Record</span></a>
                                  <a href="{{route('admin.company.index')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span class="">
                                          Company Record </span></a>

                              </li>



                          </ul>
                      </li>










                      <li class="treeview">
                          <a href="#">
                              <i data-feather="credit-card"></i>
                              <span class="">Payment Reminder</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.payment.reminder.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.payment.reminder.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.payment.reminder.index')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                                  <a href="{{route('admin.payment.reminder.index')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                              </li>

                              @if(auth()->guard('admin')->user()->type == 'Admin')
                              <li>
                                  <a href="{{route('admin.payment.reminder.all')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View all</span></a>
                                  <a href="{{route('admin.payment.reminder.all')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View all </span></a>
                              </li>
                              @endif

                          </ul>
                      </li>



                      <li class="treeview">
                          <a href="#">
                              <i data-feather="credit-card"></i>
                              <span class="">Payment System</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.paymentsystem.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.paymentsystem.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.paymentsystem.view')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                                  <a href="{{route('admin.paymentsystem.view')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                              </li>

                          </ul>
                      </li>



                      @if(auth()->guard('admin')->user()->type == 'Admin')
                      <li class="treeview">
                          <a href="#">
                              <i data-feather="credit-card"></i>
                              <span class="">Payment Logs
                                  <!-- <sup style="color: red; font-weight: 700;">new</sup> -->
                              </span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.paymentlog.logs')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Logs</span></a>
                                  <a href="{{route('admin.paymentlog.logs')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Logs</span></a>
                              </li>

                              <li>
                                  <a href="" class="d-light"><i class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> </span></a>
                                  <a href="" class="d-dark"><i class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class=""> </span></a>
                              </li>

                          </ul>
                      </li>
                      @else

                      @endif








                      @if(auth()->guard('admin')->user()->type == 'Admin')
                      <li class="treeview">
                          <a href="#">
                              <i data-feather="calendar"></i>
                              <span class="">Calender
                                  <!-- <sup style="color: red; font-weight: 700;">upd</sup> -->
                              </span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.calender.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.calender.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.calender.view')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                                  <a href="{{route('admin.calender.view')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                              </li>


                              <li>
                                  <a href="{{route('admin.cohort.controller.index')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Cohort</span></a>
                                  <a href="{{route('admin.cohort.controller.index')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Cohort</span></a>
                              </li>

                          </ul>
                      </li>

                      @elseif(auth()->guard('admin')->user()->type == 'OPS')
                      <li class="treeview">
                          <a href="#">
                              <i data-feather="calendar"></i>
                              <span class="">Calender
                                  <!-- <sup style="color: red; font-weight: 700;">upd</sup> -->
                              </span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.calender.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.calender.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.calender.view')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                                  <a href="{{route('admin.calender.view')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                              </li>


                              <li>
                                  <a href="{{route('admin.cohort.controller.index')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Cohort</span></a>
                                  <a href="{{route('admin.cohort.controller.index')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Cohort</span></a>
                              </li>

                          </ul>
                      </li>



                      @elseif(auth()->guard('admin')->user()->type == 'OPS LEAD')
                      <li class="treeview">
                          <a href="#">
                              <i data-feather="calendar"></i>
                              <span class="">Calender
                                  <!-- <sup style="color: red; font-weight: 700;">upd</sup> -->
                              </span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.calender.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.calender.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.calender.view')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                                  <a href="{{route('admin.calender.view')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                              </li>


                              <li>
                                  <a href="{{route('admin.cohort.controller.index')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Cohort</span></a>
                                  <a href="{{route('admin.cohort.controller.index')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Cohort</span></a>
                              </li>

                          </ul>
                      </li>


                      @else


                      @endif













                      @if(auth()->guard('admin')->user()->type == 'Admin')
                      <li class="treeview">
                          <a href="#">
                              <i data-feather="archive"></i>
                              <span class="">Coupon</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.coupon.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.coupon.create')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.coupon.view')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                                  <a href="{{route('admin.coupon.view')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                              </li>



                          </ul>
                      </li>
                      @else

                      @endif



                      @if(auth()->guard('admin')->user()->type == 'Admin')
                      <li class="treeview">
                          <a href="#">
                              <i data-feather="archive"></i>
                              <span class="">Placement Coupon</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.placementcoupon.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.placementcoupon.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.placementcoupon.view')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                                  <a href="{{route('admin.placementcoupon.view')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                              </li>



                          </ul>
                      </li>
                      @else

                      @endif





                      <li class="treeview">
                          <a href="#">
                              <i data-feather="mic"></i>
                              <span class="">Testimonies</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.testimony.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.testimony.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.testimony.view')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                                  <a href="{{route('admin.testimony.view')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                              </li>

                          </ul>
                      </li>





                      <li class="treeview">
                          <a href="#">
                              <i data-feather="mic"></i>
                              <span class="">Events</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.events.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.events.create')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.events.view')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                                  <a href="{{route('admin.events.view')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                              </li>

                          </ul>
                      </li>





                      @if(auth()->guard('admin')->user()->email == 'lasisisaheed5@gmail.com' || auth()->guard('admin')->user()->email == 'sak@swiftprofile.com')


                      <li class="treeview">
                          <a href="#">
                              <i data-feather="mic"></i>
                              <span class="">Interview Prep Videos</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.interviewprepvideos.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.interviewprepvideos.create')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.interviewprepvideos.view')}}" class="d-light"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                                  <a href="{{route('admin.interviewprepvideos.view')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                              </li>

                          </ul>
                      </li>

                      @endif


                      <li class="header">Careers</li>


                      <li class="treeview">
                          <a href="#">
                              <i data-feather="layers"></i>
                              <span class="">Category</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.careers.category.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.careers.category.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.careers.category.view')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                                  <a href="{{route('admin.careers.category.view')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                              </li>

                          </ul>
                      </li>



                      <li class="treeview">
                          <a href="#">
                              <i data-feather="briefcase"></i>
                              <span class="">Company</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.job.company.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.job.company.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.job.company.view')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                                  <a href="{{route('admin.job.company.view')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                              </li>

                          </ul>
                      </li>



                      <li class="treeview">
                          <a href="#">
                              <i data-feather="briefcase"></i>
                              <span class="">JOB</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.job.post.create')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                                  <a href="{{route('admin.job.post.create')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Create</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.job.post.view')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">View</span></a>
                                  <a href="{{route('admin.job.post.view')}}" class="d-dark"><i class="icon-Commit"><span
                                              class="path1"></span><span class="path2"></span></i><span
                                          class="">View</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.job.post.clicks')}}" class="d-light"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Clicks</span></a>
                                  <a href="{{route('admin.job.post.clicks')}}" class="d-dark"><i
                                          class="icon-Commit"><span class="path1"></span><span
                                              class="path2"></span></i><span class="">Clicks</span></a>
                              </li>

                          </ul>
                      </li>




                      <li class="header" style="color: #000; font-weight: 700;">Components</li>





                      <li class="treeview">
                          <a href="#">
                              <i data-feather="lock" style="color: #0828B9;"></i>
                              <span class="hovers">Authentication</span>
                              <span class="pull-right-container">
                                  <i class="fa fa-angle-right pull-right" style="color: #0828B9;"></i>
                              </span>
                          </a>
                          <ul class="treeview-menu">
                              <li>
                                  <a href="{{route('admin.account.settings')}}" class="d-light"><i class="icon-Commit"
                                          style="color: #0828B9;"><span class="path1"></span><span
                                              class="path2"></span></i><span class="hovers">Account Settings</span></a>
                                  <a href="{{route('admin.account.settings')}}" class="d-dark"><i class="icon-Commit"
                                          style="color: #0828B9;"><span class="path1"></span><span
                                              class="path2"></span></i><span class="hovers">Account Settings</span></a>
                              </li>

                              <li>
                                  <a href="{{route('admin.account.passwordsettings')}}" class="d-light"><i
                                          class="icon-Commit" style="color: #0828B9;"><span class="path1"></span><span
                                              class="path2"></span></i><span class="hovers">Password Reset</span></a>
                                  <a href="{{route('admin.account.passwordsettings')}}" class="d-dark"><i
                                          class="icon-Commit" style="color: #0828B9;"><span class="path1"></span><span
                                              class="path2"></span></i><span class="hovers">Password Reset</span></a>
                              </li>

                          </ul>
                      </li>


                      <li>
                          <a href="{{route('admin.logs.index')}}" class="hovers" target="_blank"><i
                                  data-feather="server" style="color: #0828B9;"></i><span class="hovers">Logs</span></a>
                      </li>

                      <li>
                          <a href="/" class="hovers" target="_blank"><i data-feather="home"
                                  style="color: #0828B9;"></i><span class="hovers">Main Site</span></a>
                      </li>



                  </ul>


              </div>
          </div>
      </section>
  </aside>