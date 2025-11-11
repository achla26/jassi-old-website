  <aside class="left-sidebar" data-sidebarbg="skin5">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav" class="p-t-30">
                        <li class="sidebar-item"> 
                            <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?php echo ADMIN_PATH;?>Dashboard" aria-expanded="false"><i class="mdi mdi-view-dashboard"></i><span class="hide-menu">Dashboard</span></a>
                        </li>
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?php echo ADMIN_PATH;?>Category" aria-expanded="false"><i class="mdi mdi-chart-bubble"></i><span class="hide-menu">Category</span></a></li>
                        <li class="sidebar-item"> 
                            <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?php echo ADMIN_PATH;?>Gallery" aria-expanded="false"><i class="mdi mdi-folder-multiple-image"></i><span class="hide-menu">Gallery</span></a>
                        </li>
                          <li class="sidebar-item"> <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-home"></i><span class="hide-menu">Home Page Settings </span></a>
                            <ul aria-expanded="false" class="collapse  first-level">
                                <li class="sidebar-item"><a href="<?php echo ADMIN_PATH;?>Slider" class="sidebar-link"><i class="mdi mdi-dots-vertical"></i><span class="hide-menu"> Slider </span></a></li>
                                <li class="sidebar-item"><a href="<?php echo ADMIN_PATH;?>Content" class="sidebar-link"><i class="mdi mdi-dots-vertical"></i><span class="hide-menu"> Home Content</span></a></li>
                            </ul>
                        </li>
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?php echo ADMIN_PATH;?>About" aria-expanded="false"><i class="mdi mdi-face"></i><span class="hide-menu">About Us Page</span></a></li>
                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?php echo ADMIN_PATH;?>Social" aria-expanded="false"><i class="mdi mdi-share-variant"></i><span class="hide-menu">Social Link Settings</span></a></li>

                        <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?php echo ADMIN_PATH;?>Permotions" aria-expanded="false"><i class="mdi mdi-source-branch"></i><span class="hide-menu">Permotions Link </span></a></li>

                        <li class="sidebar-item"> <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-blogger"></i><span class="hide-menu">Blog </span></a>
                            <ul aria-expanded="false" class="collapse  first-level">
                                  <li class="sidebar-item"><a href="<?php echo ADMIN_PATH;?>AddBlog" class="sidebar-link"><i class="mdi mdi-dots-vertical"></i><span class="hide-menu"> Add Blog </span></a></li>
                                <li class="sidebar-item"><a href="<?php echo ADMIN_PATH;?>Blogs" class="sidebar-link"><i class="mdi mdi-dots-vertical"></i><span class="hide-menu"> View Blogs </span></a></li>
                                <li class="sidebar-item"><a href="<?php echo ADMIN_PATH;?>BlogTags" class="sidebar-link"><i class="mdi mdi-dots-vertical"></i><span class="hide-menu"> Blogs Tags </span></a></li>
                            </ul>
                        </li>
                          <li class="sidebar-item"> <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-settings-box"></i><span class="hide-menu">Gernal Settings </span></a>
                            <ul aria-expanded="false" class="collapse  first-level">
                                  <li class="sidebar-item"><a href="<?php echo ADMIN_PATH;?>Website" class="sidebar-link"><i class="mdi mdi-dots-vertical"></i><span class="hide-menu"> Website Settings </span></a></li>
                                <li class="sidebar-item"><a href="<?php echo ADMIN_PATH;?>Profile" class="sidebar-link"><i class="mdi mdi-dots-vertical"></i><span class="hide-menu"> Profile Settings </span></a></li>
                                <li class="sidebar-item"><a href="<?php echo ADMIN_PATH;?>ChangePassword" class="sidebar-link"><i class="mdi mdi-dots-vertical"></i><span class="hide-menu"> Change Password </span></a></li>
                              
                            </ul>
                        </li>
                         <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?php echo ADMIN_PATH;?>Contact" aria-expanded="false"><i class="mdi mdi-account-alert"></i><span class="hide-menu">Users Queries</span>&nbsp;&nbsp;<span class="badge badge-danger text-white"><?php if($total > 0){echo $total; }?></span></a></li>
                       
                         <li class="sidebar-item"> <a class="sidebar-link waves-effect waves-dark sidebar-link" href="<?php echo ADMIN_PATH;?>Signout" aria-expanded="false"><i class="mdi mdi-logout"></i><span class="hide-menu">Logout</span></a></li>
                      

                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>