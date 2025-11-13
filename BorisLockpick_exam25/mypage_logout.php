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

	if (isset( $_GET["userid"])) {
		$result=_sqlqueryfunc_eh("DELETE FROM logon_sessions WHERE userid = ".$_GET["userid"]);
	}

	if (isset( $_COOKIE["logon_session"])) {
		setcookie("logon_session", $_COOKIE["logon_session"], time() - 3600);
	}

	header("Location: ./index.html");

	ob_end_flush()
?>