<?php
include 'connection/config.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<link rel="shortcut icon" HREF="image/bbbb.jpg" />
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="css/stylesheet.css" rel="stylesheet" type="text/css" media="screen" />
<link href="stylesheets/user_styles.css" rel="stylesheet" type="text/css" media="screen" />
<link href="formstyle.css" rel="stylesheet" type="text/css" media="screen" />
<link href="style.css" rel="stylesheet" type="text/css" media="screen" />
<link href="stylesheet.css" rel="stylesheet" type="text/css" media="screen" />
<link rel="stylesheet" href="css/sty.css" type="text/css">
<script src="validation.js" type="text/javascript"></script>
<link rel="Stylesheet" type="text/css" href="setting1.css"><body>
<title>Debretabor blood bank</title>
	  	    
   <link rel="stylesheet" type=" text/css"  href="css/nav.css"> 
</head>

<body>
<center>
<table style="border:1px solid #F0FFFF;border-radius:5px;margin-top:10px;margin-bottom:10px " bgcolor="white" width="95%">
      <tr>
         <td id="hth" colspan="2" bgcolor="white" height="100px" style="border:0px solid black;border-radius:5px">
         <img style="border-radius:5px;background-color:green" width="15%" height="100px" src="image/bbbb.jpg">
         <img style="border-radius:5px" width="84.65%" height="100px" src="image/AAA.png"> 
         </td>
      </tr>
<tr bgcolor="white">
<td colspan="2" height="60px">
<p align="left">
<div id="Menu">		
<table width="1200px" height="10px" id="tmen">
<tr style="text-align:center" id="men">
                     
	<div id="wrap">
    <ul class="navbar" style="margin-left:30%">
	  <li><a href="index.php" style="color:blue;">Home</a></li> 
	  <li><a href="#" style="color:blue;">Feedback</a>
	  <ul>
	  <li><a href ="sendfeedback.php" style="height:35px">Give feedback</a></li>
	   </ul></li> 	  
	   <li><a href="#" title="language" style="color:blue">Language</a>
      <ul>
	  <li><a href="aboutblood.php" style="height:35px">English</a></li>
	  <li><a href="aboutbloodA.php" style="height:35px"> አማርኛ</a></li>
      </ul>
	  </li>
      <li><a href="login.php" style="color:blue;">Login</a></li> 
	  </ul> 	   
     </div> 
                  </tr>
  </table> 
</div>
</p> 
</td>
</tr>

<tr>
<td valign="top" width="250px" bgcolor="white"> 
  <img src="image\a.jpg"width="100%"height="100">
  <div class="mid-right" style=" width:275px; height:450px; border-bottom: 1px solid #483C32;		
	margin-left:0%;
		border:solid 1px #dldbeg;
		overflow:scroll;
		overflow-x:scroll; ">	
          <h1 align="center">News</h1>
         <?php
          $newssql=  mysql_query("SELECT * FROM `news` ORDER BY `Date` DESC");
          while ($newsData=  mysql_fetch_assoc($newssql)){
              $date=$newsData['Date'];
              $Headline=$newsData['Headline'];
              $news=$newsData['News'];
         
         ?>
          <div style="margin-left: 20px;margin-top: 40px;width:100%">
          <h2 style="color:black;text-align:left;">  <?php echo $date?></h2> 
          <h4 style="color:black;text-decoration:underline;text-align:left"><?php echo $Headline?></h4> 
          <h5 style=" letter-spacing: 1px;word-spacing:3px;"><?php echo $news?> </h5>
          </div> 
          <?php
           }
          ?>
      </div>	
		<p style="margin-left:5px;"></p> 
</td>
<td  style="border:0px solid #3366CC;border-radius:5px;">
 
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
<tr>
<td align="center" >
 
 <p style="font-family:georgia,garamond,serif">
<p style="margin-left:300;margin-top:50;margin-right:25;letter-spacing: 2px;word-spacing:5px;text-align:justify"><b><i>Blood</i></b> is a fluid of growth,
a fluid of live so many people die because of the lack of blood.Blood is a combination 
of plasma (watery liquid) and cells that flows in it.It is a specialized body fluid that supplies essential substances and nutrients, 
such as sugar, oxygen, and hormones to our cells, and carries waste away 
from those cells, this waste is eventually flushed out of the body in urine, 
feces, sweat, and lungs (carbon dioxide). Blood also contains clotting agents.</p>
<p  style="margin-left:300;margin-top:50;margin-right:25;letter-spacing: 2px;word-spacing:5px;text-align:justify"><b><i>Blood</i></b> is a body fluid in 
human and other animal that delivers neccessary 
substances such nutrients and oxygen to the cells and transports metabolic waste product away from those same cells.</p>

 <img src="image\19.jpg" width="45%" height="250" style="margin-left:40px;margin-top:15px"></p>
</td>
</tr>
</table>
<?php
include 'footer.php';
?>