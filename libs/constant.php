<?php
	define('SYSTEM_PATH','http://localhost/jassi/');
	define('ADMIN_PATH',SYSTEM_PATH.'admin/');
	define('SLIDER_PATH',SYSTEM_PATH.'images/slider/');
	define('IMAGE_PATH',SYSTEM_PATH.'images/');
	define('FORM_PATH',SYSTEM_PATH.'forms/');
    define('SERVER_IMAGE_PATH',$_SERVER['DOCUMENT_ROOT'].'/images/');

?>
<?php
$actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$actual_link = explode('&', $actual_link);
$_SESSION['url'] = $actual_link;
?>