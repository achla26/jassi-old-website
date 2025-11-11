<?php include "libs/config.php";
include  "includes/header.php";
include  "includes/breadcrumb.php"; ?>
<?php
if (isset($_GET['page_no']) && $_GET['page_no'] != "") {
    $page_no = $_GET['page_no'];
} else {
    $page_no = 1;
}
?>
<!-- Blog Area Start -->
<div class="alime-blog-area section-padding-80-0 mb-70">
    <div class="container">
        <div class="row">
            <?php
            $total_records_per_page = 5;
            $offset = ($page_no - 1) * $total_records_per_page;
            $previous_page = $page_no - 1;
            $next_page = $page_no + 1;
            $adjacents = "2";

            $result_count = mysqli_query($db, "SELECT COUNT(*) As total_records FROM `blog` where `status`=1");

            $total_records = mysqli_fetch_array($result_count);
            $total_records = $total_records['total_records'];
            $total_no_of_pages = ceil($total_records / $total_records_per_page);
            $second_last = $total_no_of_pages - 1; // total page minus 1


            $blog_sql = "SELECT * FROM `blog` where `status`=1 order by `blog_id` DESC LIMIT $offset, $total_records_per_page";

            $blog_run = mysqli_query($db, $blog_sql);
            if (mysqli_num_rows($blog_run) > 0) {
                while ($blog_rows = mysqli_fetch_array($blog_run)) {
                    extract($blog_rows);
                    $blog_id = base64_encode($blog_id);
            ?>
                    <!-- Single Blog Area -->
                    <div class="col-12 col-lg-12">
                        <div class="single-post-area wow fadeInUpBig" data-wow-delay="100ms">
                            <!-- Post Thumbnail -->
                            <a href="<?php echo SYSTEM_PATH; ?>Story/<?php echo $blog_id; ?>/<?php echo change_url($blog_title); ?>" class="post-thumbnail"><img src="<?php echo IMAGE_PATH; ?>blog/<?php echo $blog_banner; ?>" alt=""></a>
                            <!-- Post Catagory -->
                            <?php if ($blog_tag != '') {

                            ?>

                                <?php
                                $blog_tag = explode(',', $blog_tag);
                                $num_tag = count($blog_tag);

                                for ($i = 0; $i < $num_tag; $i++) {
                                    $blog_tag_g = blog_tag_id($blog_tag[$i]);

                                    while ($blog_tag_row = mysqli_fetch_array($blog_tag_g)) {
                                        extract($blog_tag_row);
                                        $blog_tag_id = base64_encode($blog_tag_id);
                                    }
                                ?>
                                    <a href="<?php echo SYSTEM_PATH; ?>tags/<?php echo $blog_tag_id; ?>/<?php echo change_url($blog_tag_name); ?>" class="btn post-catagory"><?php echo $blog_tag_name; ?></a>
                            <?php }
                            } ?>


                            <div class="post-content">
                                <div class="post-meta">
                                    <a href="#"><?php echo dateFormat1($blog_date);?></a> 
                                </div>
                                <a href="<?php echo SYSTEM_PATH; ?>Story/<?php echo $blog_id; ?>/<?php echo change_url($blog_title); ?>" class="post-title"><?php echo $blog_title; ?></a>
                            </div>
                        </div>
                    </div>
            <?php }
            } ?>

        </div>
        <div class="row mt-5">
    	<div class="col-lg-2 col-sm-2 pagination"  <?php if($page_no <= 1){ echo "class='disabled'"; } ?>>
    		<a class="button " <?php if($page_no > 1){ echo "href='?page_no=$previous_page'"; } ?>>
            	<i class="fa fa-angle-left" aria-hidden="true"></i><span class="text">prev page</span>
            </a>
    	</div>
    	<div class="col-lg-7 col-sm-7 text-center pagination  ">
                                <?php 
                            if ($total_no_of_pages <= 10){       
                                for ($counter = 1; $counter <= $total_no_of_pages; $counter++){
                                    if ($counter == $page_no) {
                                   echo "<a class='item-pagination   active-pagination' >$counter</a>";  
                                        }else{
                                   echo "<a class='pagination' href='?page_no=$counter'>$counter</a>";
                                        }
                                }
                            }
                            elseif($total_no_of_pages > 10){
                                
                            if($page_no <= 4) {         
                             for ($counter = 1; $counter < 8; $counter++){       
                                    if ($counter == $page_no) {
                                   echo "<a class='item-pagination   active-pagination' >$counter</a>";  
                                        }else{
                                   echo "<a class='pagination' href='?page_no=$counter'>$counter</a>";
                                        }
                                }
                                echo "<span class='pagination'>...</span>";
                                echo "<a class='pagination' href='?page_no=$second_last'>$second_last</a>";
                                echo "<a class='pagination' href='?page_no=$total_no_of_pages'>$total_no_of_pages</a>";
                                }

                             elseif($page_no > 4 && $page_no < $total_no_of_pages - 4) {         
                                echo "<a class='pagination' href='?page_no=1'>1</a>";
                                echo "<a class='pagination' href='?page_no=2'>2</a>";
                                echo "<span class='pagination'>...</span>";
                                for ($counter = $page_no - $adjacents; $counter <= $page_no + $adjacents; $counter++) {         
                                   if ($counter == $page_no) {
                                   echo "<a class='pagination'>$counter</a>";  
                                        }else{
                                   echo "<a class='pagination' href='?page_no=$counter'>$counter</a>";
                                        }                  
                               }
                               echo "<span class='pagination'>...</span>";
                               echo "<a class='pagination' href='?page_no=$second_last'>$second_last</a>";
                               echo "<a class='pagination' href='?page_no=$total_no_of_pages'>$total_no_of_pages</a>";      
                                    }
                                
                                else {
                                echo "<a class='pagination' href='?page_no=1'>1</a>";
                                echo "<a class='pagination' href='?page_no=2'>2</a>";
                                echo "<span class='pagination'>...</span>";

                                for ($counter = $total_no_of_pages - 6; $counter <= $total_no_of_pages; $counter++) {
                                  if ($counter == $page_no) {
                                   echo "<a  class='item-pagination   active-pagination' >$counter</a>";  
                                        }else{
                                   echo "<a href='?page_no=$counter' class='pagination'>$counter</a>";
                                        }                   
                                        }
                                    }
                            }
                        ?>
                            
                                <?php if($page_no < $total_no_of_pages){
                                    echo "<a href='?page_no=$total_no_of_pages' class='pagination'>Last </a>";
                                } ?>
                            
                        </div>
                       
                         

                        <div class="col-lg-2 col-sm-2  pagination"   <?php if($page_no >= $total_no_of_pages){ echo "class='disabled'"; } ?>>
				    		<a class="button " <?php if($page_no < $total_no_of_pages) { echo "href='?page_no=$next_page'"; } ?>>
				                 <span class="text-right">Next</span><i class="fa fa-angle-right" aria-hidden="true"></i>
				                            </a>
				    	</div>
                       
                    </div>
          
                <br>
						<center><strong>Page <?php echo $page_no." of ".$total_no_of_pages; ?></strong></center>  
    </div>
</div>
<!-- Blog Area End -->
<?php include  "includes/footer.php"; ?>