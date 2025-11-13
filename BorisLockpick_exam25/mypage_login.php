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
   <title>Boris' Lockpick SEASONSALE</title>
   
</head>

<body bgcolor=#020202 leftmargin=0 topmargin=0 marginwidth=0 marginheight=0>
<style>
  body {
    background-image: url("data:image/svg+xml,<?php echo $candSvg; ?>");
    background-repeat: repeat;
    background-attachment: fixed;
  }
</style>

<table width=100% height="178" border="0" cellpadding="0" cellspacing="0">
   <tr><td height="26" colspan="6" style="background-color: #201D1E">&nbsp;</td></tr>
   <tr>
      <td height="100" colspan="6" style="background-color: #201D1E"><a href="index.html"><img src="images/title.png" width="758" height="100" border="0"></a></td>
   </tr>
   <tr>
      <td height="52" colspan="5" style="background-color: #201D1E"><a href="lockpicking.php"><img src="images/backtocontent.png" width="500" height="52" border="0"></a></td>
      <td height="52" colspan="1" style="background-color: #201D1E"></td>
   </tr>
</table>

<?php

$result=_sqlqueryfunc_eh("SELECT * FROM customer WHERE login='"._sanitizeinput($_POST["login"])."' and pwhash='".md5($_POST["password"])."' and logins < 4");
if (mysqli_num_rows($result)==0){
	echo "<p style=\"border-left: 26px solid #020202; color: #F5F5F5; font-family: Arial;font-size: 20px;\">Invalid login\n";

	$result=_sqlqueryfunc_eh("SELECT * FROM customer WHERE login='"._sanitizeinput($_POST["login"])."'");
	if (mysqli_num_rows($result)>=0){
      $row = mysqli_fetch_array($result);
      $query = "UPDATE customer SET logins = logins + 1 WHERE uid = ".$row["uid"];
      $result=_sqlqueryfunc_eh($query);
	
	}

}
else{
	$row=mysqli_fetch_array($result);
	$userid=$row["uid"];
   $query = "UPDATE customer SET logins = 0 WHERE uid = ".$row["uid"];
   $result=_sqlqueryfunc_eh($query);

	$result=_sqlqueryfunc_eh("INSERT INTO logon_sessions VALUES (NULL, $userid)");
	$sessionid=mysqli_insert_id($mysqlobj);
	setcookie("logon_session", "$sessionid", time()+604800);
	header("Location: ./mypage_show.php?id=$userid");
	exit();
}

?>

<p align="center" style="color: #F5F5F5; font-family: Arial;font-size: 12px;">Copyright Eastwill Security</p>
</body></html>

<?php
ob_end_flush()
?>