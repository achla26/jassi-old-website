<div class="row">
                    <!-- Column --> 
                    <div class="col-md-6 col-lg-2 col-xlg-3">
                        <div class="card card-hover">
                            <div class="box bg-cyan text-center">
                                <a href="<?php echo ADMIN_PATH;?>Dashboard">
                                <h1 class="font-light text-white"><i class="mdi mdi-view-dashboard"></i></h1>
                                <h6 class="text-white">Dashboard</h6>
                            </a>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                    <div class="col-md-6 col-lg-4 col-xlg-3">
                        <div class="card card-hover">
                            <?php
                                $msg_res=user_msg();
                                $msg_num = mysqli_num_rows($msg_res);
                            ?>
                            <div class="box bg-success text-center">
                                <a href="<?php echo ADMIN_PATH;?>Contact">
                                <h1 class="font-light text-white"><i class="mdi mdi-relative-scale"></i></h1>
                                <h6 class="text-white"><span><?php echo $msg_num; ?></span> Messages</h6>
                            </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-lg-2 col-xlg-3">
                        <div class="card card-hover">
                            <div class="box bg-info text-center">
                                <h1 class="font-light text-white"><i class="mdi  mdi-chart-areaspline "></i></h1>
                                <h6 class="text-white"><span><?php echo view_count(); ?></span> Total Views</h6>
                            </div>
                        </div>
                    </div>
                   
                </div>