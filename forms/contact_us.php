<?php
  include "../libs/config.php";
   
   if(isset($_POST['save']))
  {
      $fname = get_safe_value($db,$_POST['fname']);
      $lname = get_safe_value($db,$_POST['lname']);
      $email = get_safe_value($db,$_POST['email']);
      $subject = get_safe_value($db,$_POST['subject']);
      $message = get_safe_value($db,$_POST['message']);
$phone = get_safe_value($db,$_POST['phone']);

$subject = htmlentities($subject);
$subject = htmlentities($message);
        $query_upload="insert into  `contact_us`(`fname`,`lname`,`email`,`subject`,`message`,`mobile`) values('$fname','$lname','$email','$subject','$message','$phone')";
      $run = mysqli_query($db,$query_upload);
            if($sql)
            {
              $_SESSION['msg'] = "
               <script>
                   alert('Your Query is submitted successfully :)');
               </script>";
               redirect(SYSTEM_PATH.'Contact');
            }
            else
            {
             $_SESSION['msg'] ="
               <script>
                   alert('Something went wrong');
               </script>";  
              redirect(SYSTEM_PATH.'Contact');
            }
          }
    
  ?>