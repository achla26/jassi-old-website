<!-- Follow Area Start -->
<section class="follow-area clearfix ">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-heading text-center">
                    <h2>Follow Instagram</h2>
                    <!-- <p>@Alime_photographer</p> -->
                </div>
            </div>
        </div>
    </div>
    <script src="https://static.elfsight.com/platform/platform.js" data-use-service-core defer></script>
<div class="elfsight-app-73622a1b-10bd-43e8-893a-7818de599617" data-elfsight-app-lazy></div>

    <!-- Instagram Feed Area -->
    <!-- <div class="instragram-feed-area owl-carousel">
       Single Instagram Item -->
         <!-- <div class="single-instagram-item">
            <img src="img/bg-img/11.jpg" alt="">
            <div class="instagram-hover-content text-center d-flex align-items-center justify-content-center">
                <a href="#">
                    <i class="ti-instagram" aria-hidden="true"></i>
                    <span>Alime_photographer</span>
                </a>
            </div>
        </div> 
    </div> -->
</section>
<!-- Follow Area End -->
<?php include  "promotion.php"; ?>
<!-- Footer Area Start -->
<footer class="footer-area my-2">
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center">
            <div class="col-md-4">
                <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    Copyright &copy;<script>
                        document.write(new Date().getFullYear());
                    </script> | All rights reserved
                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                </p>
            </div>
            <div class="col-md-4 d-flex justify-content-center">
                <div class="footer-logo w-25">
                    <a href="#"><img src="<?php echo IMAGE_PATH;?>other/<?php echo $header_logo;?>" alt="" ></a>
                </div>
            </div>
            <div class="col-md-4  ">
                <div class="social-info ">
                    <ul class="d-flex justify-content-around">
                        <?php
                        $res = social();
                        if (mysqli_num_rows($res) > 0) {
                            while ($row = mysqli_fetch_array($res)) {
                                extract($row);
                            }
                        ?>

                            <?php
                            if ($facebook != '') {
                            ?>
                                <li class="li_shell"><a href="<?php echo $facebook; ?>" class="social-icon"> <i class="fa fa-facebook"></i></a></li>
                            <?php }
                            if ($instagram != '') {
                            ?>
                                <li class="li_shell"><a href="<?php echo $instagram; ?>" class="social-icon"> <i class="fa fa-instagram"></i></a></li>

                            <?php
                            }
                            if ($youtube != '') {
                            ?>
                                <li class="li_shell"><a href="<?php echo $youtube; ?>" class="social-icon"> <i class="fa fa-youtube"></i></a></li>
                            <?php }
                            if ($twitter != '') {
                            ?>
                                <li class="li_shell"><a href="<?php echo $twitter; ?>" class="social-icon"> <i class="fa fa-twitter"></i></a></li>
                            <?php }
                            if ($google_plus != '') {
                            ?>
                                <li class="li_shell"><a href="<?php echo $google_plus; ?>" class="social-icon"> <i class="fa fa-google"></i></a></li>
                            <?php }
                            ?>
                            <?php
                            if ($snapchat != '') {
                            ?>
                                <li class="li_shell"><a href="<?php echo $snapchat; ?>" class="social-icon"> <i class="fa fa-snapchat"></i></a></li>
                            <?php
                            }
                            if ($rss != '') {
                            ?>
                                <li class="li_shell"><a href="<?php echo $rss; ?>" class="social-icon"> <i class="fa fa-rss"></i></a></li>
                            <?php }
                            if ($pinterest != '') {
                            ?>
                                <li class="li_shell"><a href="<?php echo $pinterest; ?>" class="social-icon"> <i class="fa fa-pinterest"></i></a></li>
                            <?php }
                            if ($linked != '') {
                            ?>
                                <li class="li_shell"><a href="<?php echo $linked; ?>" class="social-icon"> <i class="fa fa-linkedin"></i></a></li>
                        <?php }
                        }
                        ?>

                    </ul>
                </div>

            </div>
        </div>
    </div>
    <a  class="whats-app" href="https://wa.me/918699210093" target="_blank">
    <i class="fa fa-whatsapp my-float"></i>
</a>
</footer>
<!-- Footer Area End -->

<!-- **** All JS Files ***** -->
<!-- jQuery 2.2.4 -->
<script src="<?= SYSTEM_PATH?>js/jquery.min.js"></script>
<!-- Popper -->
<script src="<?= SYSTEM_PATH?>js/popper.min.js"></script>
<!-- Bootstrap -->
<script src="<?= SYSTEM_PATH?>js/bootstrap.min.js"></script>
<!-- All Plugins -->
<script src="<?= SYSTEM_PATH?>js/alime.bundle.js"></script>
<!-- Active -->
<script src="<?= SYSTEM_PATH?>js/default-assets/active.js"></script>

</body>

</html>