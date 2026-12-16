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
    <ul class="navbar" style="margin-left:20%">
		<li><a href="index.php" style="color:blue;">Home</a></li> 
	   
	  <li><a href="#"  style="color:blue">Donor</a>
      <ul>
	  <li><a href="viewdonationrequest.php" style="height:35px">View donation request</a></li>
      <li><a href="realdonor.php" style="height:35px">Register donor</a></li>
	  <li><a href="updateregistereddonor.php" style="height:40px;">Update registered donor</a></li>
	  <li><a href="searchrealdonor.php" style="height:30px">Search registered donor</a></li>
	  </ul>
	  </li>
		
		<li><a href="#"title="Create Account" style="color:blue">Blood</a>
      <ul>
      <li><a href="collectblood.php" style="height:35px">Register blood</a></li>
	  <li><a href="viewregisteredblood.php" style="height:35px">View registered blood</a></li>
	  <li><a href="searchcollectedblood.php" style="height:35px">Search registered blood</a></li>
	  </ul>
	  </li>
  
	  <li><a href="#" style="color:blue;">Feedback</a>
	  <ul>
      <li><a href="sendfeedback.php" style="height:35px">Give feedback</a></li>
	  </ul>
	  </li> 
	  <li><a href="help/nursehelp.pdf" style="color:blue;">Help</a></li> 	 
      	  <li><a href="#"title="Create Account" style="color:blue"><i><?php echo $_SESSION["sess_user"];?></i></a>
	   <ul>
      <li><a href ="changepasswordnurse.php" style="height:35px">Change password</a></li>
	  <li><a href ="logout_modal.php" style="height:35px">Logout</a></li>
	  </ul>
	  </li> 
	  </ul>  
</div>
         </tr>
      </table>  
</p>
</td>
<tr>
<td valign="top" width="250px" bgcolor="white">
<img src="image\a.jpg"width="100%"height="100">
  <div class="mid-right" style=" width:275px; height:450px; border-bottom: 1px solid #483C32;		
	margin-left:0%;
		border:solid 1px #dldbeg;
		overflow:scroll;
		overflow-x:scroll; ">	
          <h1 align="center"><marquee behavior="alternate" direction="right"  bgcolor="white" scrollamount="1" width="300" height="36"> News</marquee></h1>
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