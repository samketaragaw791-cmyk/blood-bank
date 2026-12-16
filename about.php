<?php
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
	  <li><a href="about.php" style="height:35px">English</a></li>
	  <li><a href="aboutA.php" style="height:35px"> አማርኛ</a></li>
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
 
 	<div id="contentcenter" style="width:650px;height: 500px; 
		margin-left:0%;
		border:solid 4px #dldbeg;
		overflow:scroll;
		overflow-x:scroll;">	
		<br>
<h2>Debretabor blood bank services</h2>	<br>	
 <p style="font-family:georgia,garamond,serif">
 
<p style="margin-left:300;margin-top:50;margin-right:25;letter-spacing: 1px;word-spacing:3px;text-align:justify">
<p style="margin-left:300;margin-top:50;margin-right:25;letter-spacing: 1px;word-spacing:3px;text-align:justify">
Debretabor blood bank is one of the Ethiopian Blood bank Services and it was established by the federal government 
and Amara regional state since in 2006 E.C This organization Provide blood for client hospitals, these client hospitals 
receive blood by reqesting the blood and get response from the blood bank.</p>

<p style="margin-left:300;margin-top:50;margin-right:25;letter-spacing: 1px;word-spacing:3px;text-align:justify">
This organization was begun giving small capacity of blood service. The aim of the organization is to provide 
efficient service to user, to increase the capacity for providing blood to the recipient, to increases the number of blood donors 
by teaching the society and facilitating blood donating services.</p>

<p style="margin-left:300;margin-top:50;margin-right:25;letter-spacing: 1px;word-spacing:3px;text-align:justify">
From time to time the capacity of this bank is increasing but the bank was working with manual system and this makes the employee 
to fail with data redundancy and erroneous data storing. Generally this organization has established to save the life of people who 
are affected by these problems like accidents, cancer, sickle cell, premature surgery.</p>

<p style="margin-left:300;margin-top:50;margin-right:25;letter-spacing: 1px;word-spacing:3px;text-align:justify">
Blood is universally recognized as the most precious element that sustains life. It saves innumerable lives across the world in a 
variety of conditions. The need for blood is great - on any given day, approximately 39,000 units of Red Blood Cells are needed. 
More than 29 million units of blood components are transfused every year.</p>

<p style="margin-left:300;margin-top:50;margin-right:25;letter-spacing: 1px;word-spacing:3px;text-align:justify">Despite the increase in the number of donors, blood remains in short supply during emergencies, mainly attributed to the lack of 
information and accessibility. </p>
  <img src="image\19.jpg" width="45%" height="250" style="margin-left:40px;margin-top:15px"></p>
 </div>
</td>
</tr>
</table>
<?php
include 'footer.php';
?>