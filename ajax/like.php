<?php
include "../libs/config.php";
	if(isset($_POST['name']))
	{
      $ip = $_SERVER['REMOTE_ADDR'];
		  $blog_id = $_POST['blog_id'];
  
      $sel_like = "select * from `blog_like` where `ip_address` = '$ip' and `blog_id` = '$blog_id'";
      $sel_run = mysqli_query($db,$sel_like);
      $num1= mysqli_num_rows($sel_run);
      if( $num1 >0)
      {
         echo '<span id="heart<?php echo $blog_id;?>" ><i class="fa fa-heart" style="color: red; font-size: 20px; margin: 1px;"></i></span><span class="like-count">'.$num1.' Likes</span>';
      }
      else
      {
        $insrt_like = "insert into `blog_like`(`blog_id`,`ip_address`) values('$blog_id','$ip')";
        $insert_run = mysqli_query($db,$insrt_like);

        $sel_like1 = "select * from `blog_like` where `ip_address` = '$ip' and `blog_id` = '$blog_id'";
        $sel_run1 = mysqli_query($db,$sel_like1);
        $num = mysqli_num_rows($sel_run1);

        echo '<span id="heart<?php echo $blog_id;?>" ><i class="fa fa-heart" style="color: red; font-size: 20px; margin: 1px;"></i></span><span class="like-count">'.$num.' Likes</span>';
      }
	
  }   
?>

