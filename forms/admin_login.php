<?php
  include "../libs/config.php";
if(isset($_POST['submit']))
{
    $admin_username = get_safe_value($db,$_POST['admin_username']);
    $admin_password = get_safe_value($db,$_POST['admin_password']);
    $admin_username = htmlentities($admin_username);
    
    $admin_password = md5($admin_password);
   
    $login_sql = "select *  from `admin` where `admin_username`='$admin_username' and `admin_password`='$admin_password'";
    $login_run = mysqli_query($db,$login_sql);
    $login_num=mysqli_num_rows($login_run);
    if($login_num >0)
    {
        while($login_row = mysqli_fetch_array($login_run))
            {
              extract($login_row);
            }
            $_SESSION['admin_id'] = $admin_id;
            $_SESSION['role'] = $role;
            $_SESSION['admin_username']=$admin_username;
            $_SESSION['admin_name']=$admin_name;

           redirect(ADMIN_PATH.'Dashboard');
    }
    else
    {
        $_SESSION['msg'] ="<div class='alert alert-danger' role='alert'>
                 <button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
                 <strong>Alert! </strong> email and password does not match.
               </div>
               <script>
                   window.setTimeout(function() {
                   $('.alert').fadeTo(500, 0).slideUp(500, function(){
                       $(this).remove();
                   });
               }, 4000);
               </script>";  
    redirect(ADMIN_PATH);
    }
}  
?>
