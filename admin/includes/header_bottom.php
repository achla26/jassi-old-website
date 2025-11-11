<?php
$admin = admin();
                  while($row = mysqli_fetch_array($admin))
                  {
                    extract($row);
                  }
?>
<header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header" data-logobg="skin5">
                    <!-- This is for the sidebar toggle which is visible on mobile only -->
                    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i class="ti-menu ti-close"></i></a>
                    <!-- ============================================================== -->
                    <!-- Logo -->
                    <!-- ============================================================== -->
                    <a class="navbar-brand" href="index.html">
                        <!-- Logo icon -->
                        <b class="logo-icon p-l-10">
                            <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                            <!-- Dark Logo icon -->
                            <img src="<?php echo ADMIN_PATH;?>assets/images/logo-icon.png" alt="homepage" class="light-logo" />
                           
                        </b>
                        <!--End Logo icon -->
                         <!-- Logo text -->
                        <span class="logo-text">
                             <!-- dark Logo text -->
                             <img src="<?php echo ADMIN_PATH;?>assets/images/logo-text.png" alt="homepage" class="light-logo" />
                            
                        </span>
                        <!-- Logo icon -->
                        <!-- <b class="logo-icon"> -->
                            <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                            <!-- Dark Logo icon -->
                            <!-- <img src="<?php echo ADMIN_PATH;?>assets/images/logo-text.png" alt="homepage" class="light-logo" /> -->
                            
                        <!-- </b> -->
                        <!--End Logo icon -->
                    </a>
                       <a class="topbartoggler d-block d-md-none waves-effect waves-light" href="javascript:void(0)" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><i class="ti-more"></i></a>
                </div>
                <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">
                     <ul class="navbar-nav float-left mr-auto">
                        <li class="nav-item d-none d-md-block"><a class="nav-link sidebartoggler waves-effect waves-light" href="javascript:void(0)" data-sidebartype="mini-sidebar"><i class="mdi mdi-menu font-24"></i></a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                             <span class="d-none d-md-block"><?php echo $_SESSION['admin_username'];?></span>
                            
                            </a>
                           
                        </li>
                      
                    </ul>
                     <ul class="navbar-nav float-right">
                       
                 
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle waves-effect waves-dark" href="" id="2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="font-24 mdi mdi-comment-processing"></i><span style="position: absolute;" class="badge badge-success text-white"><?php if($total > 0){echo $total; }?></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right mailbox animated bounceInDown" aria-labelledby="2">
                                <ul class="list-style-none">
                                    <li>
                                        <div class="">
                                             <!-- Message -->
                                             <?php
                                 $i=1;
                                  $user_msg_sql = "select * from `contact_us` order by contact_us_id desc limit 5";
                                $user_msg_run = mysqli_query($db,$user_msg_sql);
                                   while($row=mysqli_fetch_array($user_msg_run))
                                   {
                                     extract($row);
                                   
                                 ?>
                                            <a href="<?php echo ADMIN_PATH;?>Contact" class="link border-top">
                                                <div class="d-flex no-block align-items-center p-10">
                                                    <span class="btn btn-primary btn-circle"><i class="ti-user"></i></span>
                                                    <div class="m-l-10">
                                                        <h5 class="m-b-0"><?php echo $name = $fname.' '. $lname;?></h5> 
                                                        <span style="font-weight: 700; font-size: 16px;" class="mail-desc"><?php echo $subject;?></span><br> 
                                                        <span><?php echo substr($message,0,80);?>..</span>
                                                    </div>
                                                </div>
                                            </a>
                                        <?php } ?>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </li>
                       
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic" href="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php echo IMAGE_PATH;?>other/<?php echo $admin_image;?>" style="width: 50px;height: 50px;" alt="user" class="rounded-circle" width="31"></a>
                            <div class="dropdown-menu dropdown-menu-right user-dd animated">
                                <a class="dropdown-item" href="<?php echo ADMIN_PATH;?>Profile"><i class="ti-user m-r-5 m-l-5"></i> My Profile</a>
                                <a class="dropdown-item" href="<?php echo ADMIN_PATH;?>Contact"><i class="ti-email m-r-5 m-l-5"></i> Inbox</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?php echo ADMIN_PATH;?>ChangePassword"><i class="ti-settings m-r-5 m-l-5"></i> Change Pssword</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?php echo ADMIN_PATH;?>Signout"><i class="fa fa-power-off m-r-5 m-l-5"></i> Logout</a>
                            </div>
                        </li>
                       
                    </ul>
                </div>
            </nav>
        </header>