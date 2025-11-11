<?php
  include "../libs/config.php";

    $user_email = mysqli_real_escape_string($db,$_POST['user_email']);
    $user_pass1 = mysqli_real_escape_string($db,$_POST['user_pass']);
    $user_email = htmlentities($user_email);
    
    $user_pass1 = md5($user_pass1);
   
    $login_sql = "select *  from `users` where `user_email`='$user_email' and `user_pass1`='$user_pass1'";
    $login_run = mysqli_query($db,$login_sql);
    $login_num=mysqli_num_rows($login_run);
    if($login_num >0)
    {
        while($login_row = mysqli_fetch_array($login_run)) 
            {
              extract($login_row);
            
            if($user_active == '1' and $user_code == 'Done')
            {
                if($status == '1') 
                {
                    $_SESSION['user_id'] = $user_id;
                    $username =  explode('@',$user_email);
                    $_SESSION['user_fullname'] = $username[0];
                    $_SESSION['user_email']=$user_email;
                    $_SESSION['user_pass1']=$user_pass1;
                    $_SESSION['user_mobile']=$user_mobile;

                    redirect(SYSTEM_PATH."Dashboard");
                }
                else
                {
                    $_SESSION['msg'] ="<div class='alert alert-danger' role='alert'>
                             <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                             <strong>Warning!</strong>Your Account is deactivated by Admin.
                           </div>
                           <script>
                               window.setTimeout(function() {
                               $('.alert').fadeTo(500, 0).slideUp(500, function(){
                                   $(this).remove();
                               });
                           }, 4000);
                           </script>";
                           redirect(SYSTEM_PATH."Signin");
                }
            }

            else
                {
                    $_SESSION['msg'] ="<div class='alert alert-danger' role='alert'>
                             <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                             <strong>Warning!</strong>Please Verify Your Account.
                           </div>
                           <script>
                               window.setTimeout(function() {
                               $('.alert').fadeTo(500, 0).slideUp(500, function(){
                                   $(this).remove();
                               });
                           }, 4000);
                           </script>";
                  header("location: $system_url/login.php");
                }
            }
            
    }
    else
    {
        $_SESSION['msg'] ="<div class='alert alert-danger' role='alert'>
                             <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                             <strong>Warning!</strong> Email and Password does not match.
                           </div>
                           <script>
                               window.setTimeout(function() {
                               $('.alert').fadeTo(500, 0).slideUp(500, function(){
                                   $(this).remove();
                               });
                           }, 4000);
                           </script>";
                  header("location: $system_url/login.php");
     
    }

             
        
   
  

?>
