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
	  	  
	   <li><a href="#"title="Create Account" style="color:blue">Language</a>
      <ul>
	  <li><a href="index.php" style="height:35px">English</a></li>
	  <li><a href="developerA.php" style="height:35px"> አማርኛ</a></li>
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
 
 	<div id="contentcenter" style="width:650px;height: 550px; 
		margin-left:0%;
		border:solid 4px #dldbeg;
		overflow:scroll;
		overflow-x:scroll;">		  
 <p style="margin-left:0px; font-size:25"><b><i>This project is done by group 2 4<sup>th</sup> year computer science graduate class students.
 </i></b></p> <br/><br/>
 <p>
<img src="image\yes.jpg"width="35%"height="100">
 <p>   Yeshambel Asmare</p>
 <p>   pn: 0904564824</p>
 <p>   Email: yeshambelasmare665@gmail.com</p>
 </p><br/><br/>
 <p>
 <img src="image\sis.jpg"width="35%"height="100">
 <p>   Sisaynesh Antehunegn</p>
 <p>   pn: 0935702396</p>
 <p>   Email: yeshambelasmare665@gmail.com</p>
 </p><br/><br/>
 <p>
 <img src="image\yib.jpg"width="35%"height="100">
 <p>   Yibeltal Aschenek</p>
 <p>   pn: 0921286092</p>
 <p>   Email: yeshambelasmare665@gmail.com</p>
 </p><br/><br/>
 <p>
 <img src="image\Age.png"width="35%"height="100">
 <p>   Agegnehu Adane</p>
 <p>   pn: 0949979490</p>
 <p>   Email: yeshambelasmare665@gmail.com</p>
 </p>
 </div>
</td>
</tr>
</table>
<?php
include 'footer.php';
?>