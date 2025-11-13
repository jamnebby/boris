<?php
   ob_start();
   error_reporting(E_ALL ^ E_NOTICE);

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $userid = $_GET['id'];
  $current_password = $_POST['current_password'];
  $new_password = $_POST['new_password'];

  $query = "SELECT pwhash FROM customer WHERE uid = ".$userid;
  $result=_sqlqueryfunc_eh($query);

  $row = mysqli_fetch_assoc($result);

  if ($row['pwhash'] == md5($current_password)) {
    $query = "UPDATE customer SET pwhash = '".md5($new_password)."' WHERE uid = ".$userid;
    $result=_sqlqueryfunc_eh($query);

		header("Location: ./mypage_show.php?id=$userid&changed=1");
    exit;
  } else {
    header("Location: ./mypage_show.php?id=$userid&error=1&password=TRUE");
    exit;
  }
}

?>

<table>
<form method="post">
<?php
   if (isset( $_GET["userid"])) {
      echo "<tr><td><input type=\"hidden\" name=\"userid\" value=\"". $_GET["id"]."\"></td></tr>";
   }
?>
<tr><td style="border-left: 26px solid #020202;"><div style="color: #F5F5F5; font-family: Arial;font-size: 20px;">Current password</div></td><td><input type="password" name="current_password"></td></tr>
<tr><td style="border-left: 26px solid #020202;"><div style="color: #F5F5F5; font-family: Arial;font-size: 20px;">New password</div></td><td><input type="password" name="new_password"></td></tr>
<tr><td style="border-left: 26px solid #020202;" align="right" colspan="2"><input type="submit" value="Change password"></td></tr>
</table>

<p align="center" style="color: #F5F5F5; font-family: Arial;font-size: 12px;">Copyright Eastwill Security</p>
</body></html>

<?php
ob_end_flush()
?>