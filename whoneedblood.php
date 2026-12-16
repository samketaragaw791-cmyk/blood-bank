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
</head>

<body>
<center>
<table style="border:1px solid #F0FFFF;border-radius:5px;margin-top:10px;margin-bottom:10px " bgcolor="white" width="1100px">
<tr>
<td id="hth" colspan="2" bgcolor="white" height="100px" style="border:0px solid black;border-radius:5px ">
<img style="border-radius:5px;background-color:green" width="250px" height="100px" src="image/bbbb.jpg">
<a href="index.php"><img style="border-radius:5px" width="945px" height="100px" src="image/AAA.png"></a>
</td>
</tr>
<tr bgcolor="white">
<td colspan="2" height="60px">
<p align="left">
<div id="Menu">		
<table width="1200px" height="10px" id="tmen">
<tr style="text-align:center" id="men">
  <td><a href="index.php">Home</a></td>
  <td><a href="sendfeedback.php">Feedback</a></td>
   <td><a href="help.php">Help</a></td>
  <td><a href="contactus.php">Language</a></td>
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
 <p>
<p style="margin-left:300;margin-top:50;margin-right:25;letter-spacing: 2px;word-spacing:5px;text-align:justify"><b><i>Blood transfusions</i></b> are very common. 
Each year,money ethiopia people need blood transfusions. This procedure is used for people of all ages. Many people who have surgery need blood 
transfusions because they lose blood during their operations. For example, about one-third of all heart surgery patients have a transfusion. 
Some people who have serious injuries such as from car crashes, war, or natural disasters need blood transfusions to replace blood lost 
during the injury. Generally Debre tabor blood bank established to save the life of people who are affected by these problem like accidents, 
cancer, sickle cell, premature and surgery etc.by collecting blood from voluntary donor transfer to hosppital through patient name.</p>
 <img src="image\z.jpg" width="45%" height="250" style="margin-left:40px;margin-top:15px"></p>
</td>
</tr>
</table>
								
<?php
include 'footer.php';
?>