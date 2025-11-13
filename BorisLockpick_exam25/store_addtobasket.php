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
   require "getbaskettotal.php";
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
			$result=_sqlqueryfunc_eh("INSERT INTO borislpbasket (uid) VALUES (NULL)");
			$basketid = mysqli_insert_id($mysqlobj);
			setcookie("borislp_basket", "$basketid");
		}
		else{
			$basketid = $_COOKIE["borislp_basket"];
		}
		$result = _sqlqueryfunc_eh("SELECT COUNT(*) FROM borislpbasket");
		if ($result == 0){
			$result=_sqlqueryfunc_eh("INSERT INTO borislpbasket (uid) VALUES ($basketid)");
		}

		$qty = 1;
		if (isset($_GET["quantity"])){
			$qty = $_GET["quantity"];
		}

		$prodid = $_GET["id"];
		$added=_sqlqueryfunc_eh("SELECT * FROM products WHERE uid = $prodid");

		$row = mysqli_fetch_array($added);
		echo "<p style=\"border-left: 26px solid #020202; color: #F5F5F5; font-family: Arial;font-size: 20px;\">Added ".$row["name"]." (".$row["description"].") to your shopping basket</p>";

		$insert=_sqlqueryfunc_eh("INSERT INTO lpbasket_entry_global VALUES ($basketid, $prodid, $qty)");

		header("Location: store.php");
	?>

<p align="center" style="color: #F5F5F5; font-family: Arial;font-size: 12px;">Copyright Eastwill Security</p>
</body></html>

<?php
	ob_end_flush()
?>
