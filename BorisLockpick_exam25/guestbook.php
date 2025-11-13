<?php
ob_start();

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


if(isset($_POST['submit'])) {
  $name = $_POST['name'];
  $comment = $_POST['comment'];

  $file = fopen('backend/comments.data', 'a');
  fwrite($file, '<b>' . _sanitizeinput($name) . ':</b> ' . _sanitizeinput($comment) . '<br>');
  fclose($file);
}

?>
</td></tr></table>
<form action="" method="post">
<div style="border-left: 26px solid #020202; color: #F5F5F5; font-family: Arial;font-size: 20px;">Name: <br><input type="text" name="name"></div><br>
<div style="border-left: 26px solid #020202; color: #F5F5F5; font-family: Arial;font-size: 20px;">Comment: <br><textarea name="comment" rows="5" cols="40"></textarea></div><br>
<div style="border-left: 26px solid #020202;"><input type="submit" name="submit" value="Submit"></div>
</form>

<hr>

<div style="border-left: 26px solid #020202; overflow: auto; width: 600px; height: 150px; scrollbar-base-color: #020202; color: #F5F5F5; font-family: Arial;font-size: 20px;">
<table width="550">
<?php
if(file_exists('backend/comments.data')) {
  echo file_get_contents('backend/comments.data');
  // $result=file_get_contents('backend/comments.data');
  // $row=mysqli_fetch_array($result);
  // while($row){
  // 	  echo "<tr><td valign=\"top\" width=\"15\">Message:</td><td>".str_replace(chr(10), "<br>", $row)."</td></tr>\n";
  //   	echo "<tr><td colspan=\"2\"><hr></td></tr>\n";
  //   	$row=mysqli_fetch_array($result);
  // }

}
?>
</table>
</div>

<p align="center" style="color: #F5F5F5; font-family: Arial;font-size: 12px;">Copyright Eastwill Security</p>
</body></html>

<?php
ob_end_flush()
?>