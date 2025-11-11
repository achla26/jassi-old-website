<?php
function pr($arr){
	echo '<pre>';
	print_r($arr);
} 

function prx($arr){
	echo '<pre>';
	print_r($arr); 
	die();
} 

function get_safe_value($db,$str){
	if($str!=''){
		$str=trim($str);
		return mysqli_real_escape_string($db,$str);
	}
}

function gernal_setting()
{
	global $db;
	$sql=mysqli_query($db,"SELECT * FROM `gernal_setting` where `gernal_setting_id`='1'");
 	return $sql;
}
function admin()
{
	global $db;
	$sql=mysqli_query($db,"SELECT * FROM `admin` where `admin_id`='1'");
 	return $sql;
}
function dateFormat($date){
	$str=strtotime($date);
	return date('M d, Y  h:i:s A',$str);
}

function dateFormat1($date){
	$str=strtotime($date);
	return date('M d, Y',$str);
}

function redirect($link){
	?>
	<script>
	window.location.href='<?php echo $link?>';
	</script>
	<?php
	die();
}
function user_profile($id)
{
	global $db;
	$user_address_sql = "select *  from `users` where `user_id`='$id'";
	$user_address_run = mysqli_query($db,$user_address_sql);
	return $user_address_run;
}

function category()
{
	global $db;
	$category_sql = "select * from `category` order by `category_id` desc";
	$category_run = mysqli_query($db,$category_sql);
	return $category_run;
}
function social()
{
	global $db;
	$category_sql = "select * from `social`";
	$category_run = mysqli_query($db,$category_sql);
	return $category_run;
}
function category_status()
{
	global $db;
	$category_sql = "select * from `category` where `status`  = '1' order by `category_id` desc";
	$category_run = mysqli_query($db,$category_sql);
	return $category_run;
}

function category_select($cat)
{
	global $db;
	$category_sql = "select * from `category` where `category_id` = '$cat' and `status`  = '1'";
	$category_run = mysqli_query($db,$category_sql);
	return $category_run;
}

function gallery()
{
	global $db;
	$gallery_sql = "select * from `gallery` order by `gallery_id` desc";
	$gallery_run = mysqli_query($db,$gallery_sql);
	return $gallery_run;
}

function gallery_cat($id)
{
	global $db;
	$gallery_sql = "select * from `gallery` where `category` ='$id' order by `gallery_id` desc";
	$gallery_run = mysqli_query($db,$gallery_sql);
	return $gallery_run;
}
function blog()
{
	global $db;
	$blog_sql = "select * from `blog` order by `blog_id` desc";
	$blog_run = mysqli_query($db,$blog_sql);
	return $blog_run;
}
function blog_tag()
{
	global $db;
	$blog_tag_sql = "select * from `blog_tag` order by `blog_tag_id` desc";
	$blog_tag_run = mysqli_query($db,$blog_tag_sql);
	return $blog_tag_run;
}
function blog_tag_id($id)
{
	global $db;
	$blog_tag_sql = "select * from `blog_tag` where `blog_tag_id` = '$id' ";
	$blog_tag_run = mysqli_query($db,$blog_tag_sql);
	return $blog_tag_run;
}

function blog_select($id)
{
	global $db;
	$blog_sql = "select * from `blog` where `blog_id` = '$id'";
	$blog_run = mysqli_query($db,$blog_sql);
	return $blog_run;
}

function slider()
{
	global $db;
	 $slider_sql = "select *  from `slider` order by `slider_id`  DESC";
	$slider_run = mysqli_query($db,$slider_sql);
	return $slider_run;
}
function slider_select($id)
{
	global $db;
	 $slider_sql = "select * from `slider` where `slider_id`=$id";
	$slider_run = mysqli_query($db,$slider_sql);
	return $slider_run;
}
function slider_status()
{
	global $db;
	 $slider_sql = "select *  from `slider` where `status`= '1' order by `slider_id`  DESC";
	$slider_run = mysqli_query($db,$slider_sql);
	return $slider_run;
}
function services()
{
	global $db;
	 $services_sql = "select *  from `services`  order by `service_id`  DESC";
	$services_run = mysqli_query($db,$services_sql);
	return $services_run;
}
function user_msg()
{
	global $db;
	 $user_msg_sql = "select * from `contact_us` order by contact_us_id desc";
	$user_msg_run = mysqli_query($db,$user_msg_sql);
	return $user_msg_run;
}

function user_count_msg()
{
	global $db;
	 $user_msg_sql = "select * from `contact_us` where `status` = '0'";
	$user_msg_run = mysqli_query($db,$user_msg_sql);
	$user_msg_num = mysqli_num_rows($user_msg_run);
	return $user_msg_num;
}
function url()
{
	$actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	$actual_link = explode('/', $actual_link);
	$actual_link = $actual_link[count($actual_link)-1];
	return $actual_link;
}

function admin_url()
{
	$actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	$actual_link = explode('/', $actual_link);
	$actual_link = $actual_link[5];
	return $actual_link;
}

function views()
{
	global $db;
	$ip = $_SERVER['REMOTE_ADDR'];
	$sel_view = mysqli_query($db,"SELECT * FROM `views` where `ip_address`='$ip'");
	if(mysqli_num_rows($sel_view)>0)
	{

	}
	else
	{
		$view_add = mysqli_query($db,"insert `views`(`ip_address`) values('$ip')");
	}
	
}
function view_count()
{
	global $db;
	$sel_view = mysqli_query($db,"SELECT * FROM `views` ");
	$num_views =mysqli_num_rows($sel_view);
	return $num_views;
	
}
function change_url($val)
{
	global $db;
  $value=   strtolower($val);
    $value=   str_replace("'",'', $value);
    $value=   str_replace(',','', $value);
    $value=   str_replace('"','', $value);
    $value=   str_replace(')','', $value);
    $value=   str_replace('(','', $value);
	$value=   str_replace(' ','_', $value);
    
    return $value;   
	
}

function site_url()
{
	$actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	$actual_link = explode('/', $actual_link);
	$actual_link = $actual_link[4];
	return $actual_link;
}

?>









