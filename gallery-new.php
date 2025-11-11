<?php include "libs/config.php"; 
include  "includes/header.php";  
include  "includes/breadcrumb.php"; ?>


    <!-- Gallery Area Start -->
    <div class="alime-portfolio-area section-padding-80 clearfix">
        <div class="container-fluid">
        <div class="row">
            <div class="col-12 text-center">
                <h3>Gallery</h3>
            </div>
            <div class="col-12">
                <!-- Projects Menu -->
                <div class="alime-projects-menu">
                    <div class="portfolio-menu text-center">
                        <button class="btn active" data-filter="*">All</button>
                        <?php
                        $category = category_status();
                        $count = 1;
                        while ($category_row = mysqli_fetch_array($category)) {
                            extract($category_row);
                            // $image = IMAGE_PATH.'category/'.$category_image;
                            $category_id = base64_encode($category_id);
                        ?>

                            <button class="btn" data-filter=".human"><?= $category_name ?></button>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row alime-portfolio">
            <!-- Single Gallery Item -->
            <div class="col-12 col-sm-6 col-lg-3 single_gallery_item nature mb-30 wow fadeInUp" data-wow-delay="100ms">
                <div class="single-portfolio-content">
                    <img src="img/bg-img/3.jpg" alt="">
                    <div class="hover-content">
                        <a href="img/bg-img/3.jpg" class="portfolio-img">+</a>
                    </div>
                </div>
            </div>

        </div>

        <!-- <div class="row">
                <div class="col-12 text-center wow fadeInUp" data-wow-delay="700ms">
                    <a href="#" class="btn alime-btn btn-2 mt-15">View More</a>
                </div>
            </div> -->
        </div>
    </div>
    <!-- Gallery Area End -->
 
 
  
<?php include  "includes/footer.php"; ?>