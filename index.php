<?php include "libs/config.php";
include  "includes/header.php"; ?>
<?php
$slider = slider_status();
?>
<!-- Welcome Area Start -->
<section class="welcome-area">
    <div class="welcome-slides owl-carousel">
        <!-- Single Slide -->
        <?php
        while ($slider_row = mysqli_fetch_array($slider)) {
            extract($slider_row);
            $image =  IMAGE_PATH . 'slider/' . $slider_image;
        ?>
            <div class="single-welcome-slide bg-img bg-overlay" style="background-image: url('<?= $image ?>');">
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <!-- Welcome Text -->
                        <div class="col-12 col-lg-8 col-xl-6">
                            <div class="welcome-text">
                                <h2 data-animation="bounceInDown" data-delay="900ms">Hello <br>I'm Jassi</h2>
                                <p data-animation="bounceInDown" data-delay="500ms">I photograph very instinctively. I see how it is taken like that. I do not follow certain styles, philosophies or teachers.</p>
                                <div class="hero-btn-group" data-animation="bounceInDown" data-delay="100ms">
                                    <a class="hero-mail-contact" href="mailto:<?php echo $contact_email; ?>"><?php echo $contact_email; ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</section>
<!-- Welcome Area End -->

<!-- Gallery Area Start -->
<div class="alime-portfolio-area  clearfix">
    <div class="container">
        <div class="row my-5">
            <div class="col-lg-2 text-center"></div>
            <div class="col-lg-8 text-center">
                <h2><?php echo $title; ?></h2>
                <p><?php echo $description; ?></p>
                <h4><?php echo $sub_title; ?></h4>
            </div>
            <div class="col-lg-2 text-center"></div>
        </div>
        <div class="row">
            <?php
            $category = category_status();
            $count = 1;
            while ($category_row = mysqli_fetch_array($category)) {
                extract($category_row);
                $image = IMAGE_PATH . 'category/' . $category_image;
                $category_id = base64_encode($category_id);
            ?>

                <div class="col-lg-4 col-md-4 col-sm-4 " style="margin-bottom:50px;">
                    <a href="<?php echo SYSTEM_PATH; ?>gallery/<?php echo $category_id; ?>/<?php echo change_url($category_name); ?>" class="category">
                        <img src="<?php echo $image; ?>" style="width: 100%; height: 450px;">
                        <p style="text-decoration: none; text-align: center; font-size: 20px;"><?php echo $category_name; ?></p>
                    </a>
                </div>

            <?php } ?>
        </div>
        <style type="text/css">
            .category:hover {
                text-decoration: none;
            }

            .category:hover img {
                opacity: 0.8;
                transition: 1s;
                transform: translateY(-20px);
            }
        </style>
    </div>
</div>
<div class="alime-portfolio-area  clearfix">
    <div class="container">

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