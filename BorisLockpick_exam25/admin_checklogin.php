<?php
   ob_start();
   error_reporting(E_ALL ^ E_NOTICE);
	global $mysqlobj;

   require "backend/settings.conf";
	require "backend/security.php";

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
$result=_sqlqueryfunc_eh("SELECT * FROM employee WHERE login='"._sanitizeinput($_POST["login"])."' and pwhash='".md5($_POST["password"])."'");
if (mysqli_num_rows($result)==0){
	echo "<p style=\"color: #F5F5F5; font-family: Arial;font-size: 20px;\">Invalid login\n";
	header("Location: admin.php?error=login");
}
else{
	$row=mysqli_fetch_array($result);
	$userid=$row["uid"];

	$result=_sqlqueryfunc_eh("INSERT INTO admin_sessions VALUES (NULL, $userid)");
	$sessionid=mysqli_insert_id($mysqlobj);
	setcookie("admin_session", "$sessionid", time()+604800);
	header("Location: ./admin_show.php");
	exit();
}
?>

<p align="center" style="color: #F5F5F5; font-family: Arial;font-size: 12px;">Copyright Eastwill Security</p>
</body></html>

<?php
ob_end_flush()
?>