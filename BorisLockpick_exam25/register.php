<?php
   ob_start();
   error_reporting(E_ALL ^ E_NOTICE);

   require "backend/settings.conf";

   if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $raw = isset($_POST['candidate']) ? (string)$_POST['candidate'] : '';
      $candidate = preg_replace('/\D+/', '', $raw);
      if ($candidate === '') {

      } elseif (strlen($candidate) > 10) {

      } else {
         $file = fopen('backend/candidate.txt', 'w');
         fwrite($file, $candidate);
         fclose($file);

         if (is_file('../boris_config/ewa_exam_ef25v1') && is_executable('../boris_config/ewa_exam_ef25v1')) {
            $cmd = escapeshellcmd('../boris_config/ewa_exam_ef25v1') . ' 2>&1';
            exec($cmd, $outLines, $exitCode);
         }

  	      header("Location: ./restartnow.html");
         exit();
      }
   }
?>

<html><head>
   <title>Boris' Lockpick - Register exam-id</title>
   
</head>

<body bgcolor=#020202 leftmargin=0 topmargin=0 marginwidth=0 marginheight=0>

<table width=100% height="178" border="0" cellpadding="0" cellspacing="0">
   <tr><td height="26" colspan="6" style="background-color: #201D1E">&nbsp;</td></tr>
   <tr>
      <td height="100" colspan="6" style="background-color: #201D1E"><a href="index.html"><img src="images/title.png" width="758" height="100" border="0"></a></td>
   </tr>
   <tr>
      <td height="52" colspan="3" style="background-color: #201D1E"></td>
      <td height="52" colspan="2" align="right" style="background-color: #201D1E">
      </td>
      <td height="52" width="80" colspan="1" align="center" style="background-color: #201D1E"></td>
   </tr>
</table>

<p style=\"border-left: 26px solid #020202; color: #F5F5F5; font-family: Arial;font-size: 20px;\">Please enter candidate number before you start working on this exam:<br><br></p>
<table>
<form action="register.php" method="post">
	<tr><td><div style="border-left: 26px solid #020202; color: #F5F5F5; font-family: Arial;font-size: 20px;">Candidate number</div></td><td><input name="candidate"></td></tr>
	<tr><td align="right" colspan="2"><input type="submit" value="Register"></td></tr>
</table>
</form>


<p align="center" style="color: #F5F5F5; font-family: Arial;font-size: 12px;">Copyright Eastwill Security</p>
</body></html>

<?php
ob_end_flush()
?>
