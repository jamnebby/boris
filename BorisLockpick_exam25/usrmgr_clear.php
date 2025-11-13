<?php
   ob_start();
   error_reporting(E_ALL ^ E_NOTICE);
	global $mysqlobj;

   if (!file_exists('backend/candidate.txt')) {
      // Use 302 redirect and exit immediately
  	   header("Location: ./register.php");
      exit();
   }
   else {
      $candidate = file_get_contents('backend/candidate.txt');
   }

   $candSvg = rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="200" height="100">
      <text x="0" y="80" fill="rgba(255,255,255,0.3)" font-family="Arial" font-size="50" transform="rotate(-15)">
         '.htmlspecialchars(trim($candidate)).'
      </text>
   </svg>');

   require "backend/settings.conf";

	$mysqlobj;
	$mysqlobj = mysqli_connect($GLOBALS["dbserver"], $GLOBALS["dbusername"], $GLOBALS["dbpassword"], $GLOBALS["dbname"]);
	if ($mysqlobj == FALSE){
		echo "<p>Database error.</p>\n";

		die; // Signaler til webserver at den skal slutte å laste denne siden...
		exit();
	}

   require "sqlqueryfunc.php";
?>

<html><head>
   <title>Boris' Lockpick - Admin portal</title>
   
</head>

<?php
$referrer = getenv('HTTP_REFERER');
$result=_sqlqueryfunc_eh("SELECT * FROM customer WHERE uid=".$_GET["id"]);
$row=mysqli_fetch_array($result);
if (mysqli_num_rows($result)>0 && $referrer && strpos($referrer, 'admin_show.php') !== false){
   $query = "UPDATE customer SET logins = 0 WHERE uid = ".$_GET["id"];
   $result=_sqlqueryfunc_eh($query);
}
header("Location: admin_show.php");
?>

<p align="center" style="color: #F5F5F5; font-family: Arial;font-size: 12px;">Copyright Eastwill Security</p>
</body></html>

<?php
ob_end_flush()
?>