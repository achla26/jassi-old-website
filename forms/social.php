<?php
  include "../libs/config.php";
   
   if(isset($_POST['save']))
  {
      $facebook = get_safe_value($db,$_POST['facebook']);
      $twitter = get_safe_value($db,$_POST['twitter']);
      $google_plus = get_safe_value($db,$_POST['google_plus']);
      $rss = get_safe_value($db,$_POST['rss']);
      $pinterest = get_safe_value($db,$_POST['pinterest']);
      $linked = get_safe_value($db,$_POST['linked']);
      $youtube = get_safe_value($db,$_POST['youtube']);
      $instagram = get_safe_value($db,$_POST['instagram']);
      $snapchat = get_safe_value($db,$_POST['snapchat']);
      
       
      $query_upload="UPDATE `social` SET `facebook` = '$facebook', `twitter` = '$twitter', `google_plus` = '$google_plus', `rss` = '$rss', `pinterest` = '$pinterest', `linked` = '$linked', `youtube` = '$youtube', `instagram` = '$instagram', `snapchat` = '$snapchat' WHERE `social_id` = '1'";
      $run = mysqli_query($db,$query_upload);
            if($run)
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
               redirect(ADMIN_PATH.'Social');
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
              redirect(ADMIN_PATH.'Social');
            }
          }
    
  ?>