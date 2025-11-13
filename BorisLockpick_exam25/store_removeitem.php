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

	<?php

		$basketid=0;
		if (!isset( $_COOKIE["borislp_basket"] )) {
			echo "<p>Your shopping basket is empty, you cannot remove any items";
		}
		else{
			$basketid = $_COOKIE["borislp_basket"];
		}
		$result=_sqlqueryfunc_eh("DELETE FROM lpbasket_entry_global WHERE basketid=$basketid and prodid=".$_GET["id"]);

		$result=_sqlqueryfunc_eh("SELECT * FROM lpbasket_entry_global WHERE basketid=$basketid");

		header("Location: store_checkout.php");
	?>
</body>
</html>

<?php
	ob_end_flush()
?>
