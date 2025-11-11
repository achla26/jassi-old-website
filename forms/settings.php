<?php
  include "../libs/config.php";
   
   $system_title = get_safe_value($db,$_POST['system_title']);
   $about = get_safe_value($db,$_POST['about']);
   $system_author = get_safe_value($db,$_POST['system_author']);
   $seo_keyword = get_safe_value($db,$_POST['seo_keyword']);
   $seo_description = get_safe_value($db,$_POST['seo_description']);
   $location = get_safe_value($db,$_POST['location']);

          $sql = mysqli_query($db,"UPDATE `gernal_setting` SET `system_title` = '$system_title',
            `system_author`='$system_author',`seo_keyword`='$seo_keyword',`seo_description`='$seo_description',`location`='$location' ,`about`='$about'WHERE `gernal_setting_id` = 1");
            if($sql)
            {
              $_SESSION['msg'] = "<div class='alert alert-success' role='alert'>
                 <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                 <strong>Success!</strong>Data update successfully!
               </div>
               <script>
                   window.setTimeout(function() {
                   $('.alert').fadeTo(500, 0).slideUp(500, function(){
                       $(this).remove();
                   });
               }, 4000);
               </script>";          
              
                redirect(ADMIN_PATH.'Website');
            }
            else
            {
              $_SESSION['msg'] ="<div class='alert alert-danger' role='alert'>
                 <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                 <strong>Alert!</strong>Something went wrong.
               </div>
               <script>
                   window.setTimeout(function() {
                   $('.alert').fadeTo(500, 0).slideUp(500, function(){
                       $(this).remove();
                   });
               }, 4000);
               </script>";     
             redirect(ADMIN_PATH.'Website');
            }
 ?>

 