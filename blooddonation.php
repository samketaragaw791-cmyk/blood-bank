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
 
 	<div id="contentcenter" style="width:650px;height: 550px; 
		margin-left:0%;
		border:solid 4px #dldbeg;
		overflow:scroll;
		overflow-x:scroll;">		
 <p>
<p style="margin-left:300;margin-top:50;margin-right:25;letter-spacing: 2px;word-spacing:5px;text-align:justify"><b><i>Donating blood</i></b>  
is safe and simple. It takes approximately 10-15 minutes to complete the blood donation process. Any healthy adult between 18 years and 65 
years of age can donate blood.This is what you can expect when you are ready to donate blood. You walk into a reputed and safe blood donation centre.</p>
<ol>
<li style="margin-left:300;color: black;letter-spacing: 2px;word-spacing:5px;text-align:justify"> A few questions will be asked to determine your health status (general 
questions on health, donation history etc). & Usually you will be asked to fill out a short form.</li>
<li style="margin-left:300;color: black;letter-spacing: 2px;word-spacing:5px;text-align:justify"> Then a quick physical check will be done to check temperature, blood pressure, 
pulse and haemoglobin content in blood to ensure you are a healthy donor.</li>
<li style="margin-left:300;color: black;letter-spacing: 2px;word-spacing:5px;text-align:justify"> If found fit to donate, then you will be asked to lie down on a resting chair 
or a bed. Your arm will be thoroughly cleaned. Then using sterile equipments blood will be collected in a special plastic bag. Approximately 350 ml of
blood will be collected in one donation. Those who weigh more than 55 Kg can donate 450 ml of blood.</li>
<li style="margin-left:300;color: black;letter-spacing: 2px;word-spacing:5px;text-align:justify"> Then you must rest and relax for a few minutes with a light snack and 
something refreshing to drink. Some snacks and juice will be provided.</li>
<li style="margin-left:300;color: black;letter-spacing: 2px;word-spacing:5px;text-align:justify"> Blood will be separated into components within eight hours of donation
 The blood will then be taken to the laboratory for testing.</li>
 <li style="margin-left:300;color: black;letter-spacing: 2px;word-spacing:5px;text-align:justify"> Once found safe, it will be kept in special storage and released when 
 required. The blood is now ready to be taken to the hospital, to save lives.</li>
</ol >
  </p></div>
</td>
</tr>
</table>
								
<?php
include 'footer.php';
?>