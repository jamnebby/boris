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

	$userid=$_POST["userid"];

	$message = "";
	$error=FALSE;
	if ($_POST["name"]==""){
		$message=$message. "&name=TRUE";
		$error=TRUE;
	}
	if ($_POST["address"]==""){
		$message=$message. "&address=TRUE";
		$error=TRUE;
	}
	if (strlen($_POST["cardnumber"])!=8){
		$message=$message. "&card=TRUE";
		$error=TRUE;
	}
	if (($_POST["expyear"]<2023) || ($_POST["expyear"]>2028)){
		$message=$message. "&expiry=TRUE";
		$error=TRUE;
	}

	if ($error){
		header("Location: ./mypage_show.php?id=$userid&error=1$message");
	}
	else {
		$result=_sqlqueryfunc_eh("UPDATE customer SET name='".$_POST["name"]."',address='".$_POST["address"]."',cardnumber='".$_POST["cardnumber"]."',expiryyear=".$_POST["expyear"]." where uid=$userid");
		header("Location: ./mypage_show.php?id=$userid&changed=1");
	}

	ob_end_flush()
?>
