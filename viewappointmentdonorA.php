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
    <ul class="navbar" style="margin-left:20%">
	  <li><a href="indexA.php" style="color:blue;">ዋና</a></li> 
	  <li><a href="#"title="Create Account" style="color:blue">ደም ለጋሽ</a>
      <ul>
      <li><a href ="donorregisterA.php" style="height:35px">ተመዝገብ</a></li>
	  <li><a href =" donationrequestA.php" style="height:35px">መጠይቅ ላክ</a></li>
	  <li><a href ="viewappointmentdonorA.php" style="height:35px">ቀጠሮ እይ</a></li>
	   
	  </ul>
	  </li>
	  <li><a href="sendfeedbackA.php" style="color:blue;">አስተያየት ስጥ</a>
	 
	   </li> 
	  <li><a href="help/donorusermanual.pdf " style="color:blue;">ርዳታ</a></li> 	  
	   <li><a href="#"title="Create Account" style="color:blue">ቋንቋ</a>
      <ul>
	  <li><a href="viewappointmentdonor.php" style="height:35px">English</a></li>
	  <li><a href="viewappointmentdonorA.php" style="height:35px"> አማርኛ</a></li>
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
<td valign="top" width="250px" bgcolor="white">
<img src="image\a.jpg"width="97%"height="100">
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
<table  bgcolor="#F0F8FF" border="1" bordercolor="#000000"><td axis="3">
	  
	    <table width="300" height="200" align="center">
		 <caption><b><marquee behavior="alternate" direction="right"  bgcolor="white" scrollamount="1" width="300" height="36"> 
		 <i><b>ቀጠሮ ተመልከት</b></i></marquee></b></caption>
		<td> 
	   <p align = "center">ቀጠሮውን ለማየት የለጋሽ መለያ ቁጥር አስገባ </p> 
	    <form  method="post" action="viewappointmentA.php?go"  id="searchform" target= "_self"> 
 <br/>
		  <p align = "center">
	 <input type="text" name="DID" style="background-color: white" border="3" onKeyPress="return isNumberKey(event)"  required >
 
           	   </p><br/>
	      <p><input  type="submit" name="submit" value="ተመልከት" border="3">  
		  <input type="reset" value="አፅዳ" border="3"   style="margin-left:10px" onClick="return confirm እርግጠኛ ነህ የለጋሽ መለያ ቁጥሩ ይጥፋ ?')"> </p>
		 </td></table>
		 
		 		   <script type='text/javascript'>
 
    function ValidateAlpha(evt)
    {
    var keyCode = (evt.which) ? evt.which : evt.keyCode
    if ((keyCode < 65 || keyCode > 90) && (keyCode < 97 || keyCode > 123) && keyCode != 32 &&  keyCode != 8  &&  keyCode != 9)
	{
	alert("only letters are allowed! ")
    return false;
	}
	}

    function isNumberKey(evt)
    {
    var charCode = (evt.which) ? evt.which : event.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))
	{
	alert("only number is allowed!")
    return false;
    }  
    }
	  
    </script>
    </form> 
	</td></table>
       </td>
    </tr>
</table>
<?php
include 'footerA.php';
?>