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
      <tr><td height="52" colspan="6" style="background-color: #201D1E">&nbsp;</td></tr>
   </table>

   <font color=#F5F5F5 face="Arial"">
      <p style="border-left: 26px solid #020202; color: #F5F5F5; font-family: Arial;font-size: 20px;">On this content page you can manage your account:</p>

         <p style="border-left: 52px solid #020202;"><a href="mypage.php"><img src="images/mypagebar.png" width="500" height="75" border="0"></a></p>

      <p style="border-left: 26px solid #020202; color: #F5F5F5; font-family: Arial;font-size: 20px;">Or you can view my lockpick content like videos, tutorials and other cool tips (only for members - free signup):</p>

         <p style="border-left: 52px solid #020202;"><a href="content.php"><img src="images/contentbar.png" width="500" height="75" border="0"></a></p>

      <p style="border-left: 26px solid #020202; color: #F5F5F5; font-family: Arial;font-size: 20px;">Please also sign my guestbook:</p>

         <p style="border-left: 52px solid #020202;"><a href="guestbook.php"><img src="images/guestbookbar.png" width="500" height="75" border="0"></a></p>

      <p style="border-left: 26px solid #020202; color: #F5F5F5; font-family: Arial;font-size: 20px;">If you like this site or want to help me promote my webshop, please tell a friend:</p>

         <p style="border-left: 52px solid #020202;"><a href="tellfriend.php"><img src="images/tellfriendbar.png" width="500" height="75" border="0"></a></p>

   </font>
   <p style="color: #F5F5F5; font-family: Arial;font-size: 20px;">&nbsp;</p>

<p align="center" style="color: #F5F5F5; font-family: Arial;font-size: 12px;">Copyright Eastwill Security</p>
</body>
</html>

<?php
ob_end_flush()
?>