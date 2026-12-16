<?php
session_start();
include 'connection/config.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  
  <head>
      <link rel="shortcut icon" HREF="image/bbbb.jpg" />
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <title>Debretabor blood bank</title>
	  
      <link href="css/style.css" rel="stylesheet" type="text/css"> 
      <link href="css/left_item.css" rel="stylesheet" type="text/css">
      <link href="css/hover_dropdown.css" rel="stylesheet" type="text/css" />
      <link href="css/Login-style.css" rel="stylesheet" type="text/css">
      <script src="js/jquery-1.12.1.min.js"></script>
      <script src="bootstrap-3.3.6-dist/bootstrap-3.3.6-dist/js/bootstrap.min.js"></script>

     <!--For the slide-->
      <link href="css/slide-style.css" rel="stylesheet" type="text/css" media="all" />
      <script src="js/jquery.min.js"></script>
      <script type="text/javascript" src="js/jquery.flexisel.js"></script>
      <link href="stylesheets/user_styles.css" rel="stylesheet" type="text/css" media="screen" />
  
      <script src="validation.js" type="text/javascript"></script>
      <link rel="Stylesheet" type="text/css" href="setting1.css"><body>
      <link href="style.css" rel="stylesheet" type="text/css" media="screen" />
	  	    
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
                     
	<div id="wrap">
    <ul class="navbar" >
	  <li><a href="indexA.php" style="color:blue;">ዋና</a></li> 
	  <li><a href="sendfeedbackA.php" style="color:blue;">አስተያየት ስጥ</a>
	   </li> 	  
	   <li><a href="#"title="Create Account" style="color:blue">ቋንቋ</a>
      <ul>
	  <li><a href="news.php" style="height:35px">English</a></li>
	  <li><a href="newsA.php" style="height:35px"> አማርኛ</a></li>
      </ul>
	  </li>
 
	  </ul> 	   
     </div> 
                  </tr>
</div>
</p>
 
</td>
</tr>

<tr>
<td valign="top" width="250px" bgcolor="#E0FFFF">
 <div id="sideleft"  style="background-color:#E0FFFF;text-align: center;" ><br>
<img src="image\a.jpg"width="100%"height="130">
<div class="dropdown" style="margin-left：10;font-family:Nyala;margin-left:10px">
	<div class="dropdown-content" style="down:0;">
	<a href="aboutbloodA.php">ስለ ደም</a><br><br><br><hr>
	<a href="whoneedbloodA.php">ደም ፈላጊ </a><br><br><br><hr>
	<a href="bloodbankA.php">ስለ ደም ባንክ</a><br><br><br><hr>  
    <a href="donationprocessA.php">ደም ልገሳ አሰራር</a><br><br> 
	</div><br><br>
		<p style="margin-left:5px;"></p>
		</div>
</td>
<td  style="border:0px solid #3366CC;border-radius:5px;">
 
<table align="left" width="450px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
<tr>
<td align="center" >
 
    <div class="mid-right" style=" width:675px; height:480px; border-bottom: 1px solid #483C32;		
	margin-left:0%;
		border:solid 4px #dldbeg;
		overflow:scroll;
		overflow-x:scroll; ">	
          <h1>አዳዳስ ማስታወቂያዎች</h1>
         <?php
          $newssql=  mysql_query("SELECT * FROM `news` ORDER BY `Date` DESC");
          while ($newsData=  mysql_fetch_assoc($newssql)){
              $date=$newsData['Date'];
              $Headline=$newsData['Headline'];
              $news=$newsData['News'];
         
         ?>
          <div style="margin-left: 20px;margin-top: 40px;">
          <h2 style="color:black;text-align:left;">  <?php echo $date?></h2> 
          <h4 style="color:black;text-decoration:underline;text-align:left"><?php echo $Headline?></h4> 
          <h5 style="text-align:left;"><?php echo $news?> </h5>
          </div> 
          <?php
           }
          ?>
      </div>
   
</td>
</tr>
</table>
								
 
	<?php
   include 'footerA.php';
   ?>
  
				 