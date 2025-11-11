<?php
   include "includes/header.php";
   
	unset($_SESSION['admin_username']);
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_name']);
     unset($_SESSION['role']);
    redirect(ADMIN_PATH);
?>