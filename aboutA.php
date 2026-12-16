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
    <ul class="navbar" style="margin-left:30%">
	  <li><a href="indexA.php" style="color:blue;">ዋና</a></li>  
	  <li><a href="sendfeedbackA.php" style="color:blue;">አስተያየት ስጥ</a>
	 
	   </li> 
	  	  
	   <li><a href="#"title="Create Account" style="color:blue">ቋንቋ</a>
      <ul>
	  <li><a href="about.php" style="height:35px">English</a></li>
	  <li><a href="aboutA.php" style="height:35px"> አማርኛ</a></li>
      </ul>
	  </li>
      <li><a href="loginA.php" style="color:blue;">ግባ</a></li> 
	  </ul> 	   
     </div> 
                  </tr>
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
          <h1 align="center">አዳዳስ ማስታወቂያዎች</h1>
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
<h2>ተልዕኮ እና ራዕይ</h2>	<br>	
 <p style="font-family:georgia,garamond,serif">
 <h4>ተልዕኮ መግለጫ</h4>
<p style="margin-left:300;margin-top:50;margin-right:25;letter-spacing: 2px;word-spacing:5px;text-align:justify">
የደብረ ታቦር ደም ባንክ ህመምተኞች, ሆስፒታሎች, እና አባላት ደህንነቱ የተጠበቀ, ከፍተኛ ጥራት ያላቸውን የደም ውጤቶች እና ተዛማጅ አገልግሎቶች በማሟላት ማህበረሰባችን ማገልገል ነው </p>
<h4>ራዕይ መግለጫ</h4>
<p style="margin-left:300;margin-top:50;margin-right:25;letter-spacing: 2px;word-spacing:5px;text-align:justify">
የደብረ ታቦር ዩኒቨርሲቲ ተልዕኮውን ለማሳካት እና የወደፊቱን ተግዳሮቶች ለመወጣት ቃል ገብቷል:
    ለደንበኞች ፍላጎቶች መፈለግ እና ምላሽ መስጠት.
    ለቀጣይ መሻሻል እድሎችን መፈለግ
    ድርጅቱ, በአባልነቱ እና በማህበረሰቡ መካከል መተማመንን መገንባት
    በደም ምትክ የሚሰጡ መድሃኒቶችን እና ደም የሚያስፈልጉትን ግንዛቤ የሚያዳብር ትምህርት መስጠት.
    በቡድን ስራ አማካኝነት የድርጅቱን ጥራት, ብቃት እና ውጤታማነት ማሻሻል.
    ግለሰቦች ዋጋ የሚሰጡበትና መዋጮው ተለይቶ የሚታወቅበት የሥራ አካባቢ መፍጠር.</p>
 <img src="image\19.jpg" width="45%" height="250" style="margin-left:40px;margin-top:15px"></p>
 </div>
</td>
</tr>
</table>
								
								
<?php
include 'footerA.php';
?>