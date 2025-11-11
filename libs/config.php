<?php
session_start();
define('DB_SERVER','localhost');
define('DB_USER','root');
define('DB_PASS' ,'');
define('DB_NAME', 'jassi');
		
$db = mysqli_connect(DB_SERVER,DB_USER,DB_PASS,DB_NAME);
if (mysqli_connect_error())
{
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
$sql=mysqli_query($db,"SELECT * FROM `gernal_setting` where `gernal_setting_id`='1'");
  while($sql_row = mysqli_fetch_array($sql))
    {
        extract($sql_row);
    }

?>
<?php
   date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)
	$current_date =  date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'];?>
<?php include "constant.php";?> 
<?php include "function.php";?> 
