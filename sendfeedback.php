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
  
      <script src="validation/js/languages/jquery.validationEngine-en.js" type="text/javascript"></script>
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
    <ul class="navbar" style="margin-left:40%" >
	  <li><a href="index.php" style="color:blue;">Home</a></li> 
	  <li><a href=" " style="color:blue;">Help</a></li> 	  
	    <li><a href="#"title="Create Account" style="color:blue">Language</a>
      <ul>
	  <li><a href="sendfeedback.php" style="height:35px">English</a></li>
	  <li><a href="sendfeedbackA.php" style="height:35px"> አማርኛ</a></li>
      </ul>
	  </li> 
       
	  </ul> 	   
     </div> 
               </tr>
			   
            </table>
 
</ul>
</div>
</p>
</td>
</tr>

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
 
				<div class="modal-content ">	
			
			
			    <div class="modal-header">
					
					<div class="modal-title"><h2 style="margin-left:50;margin-top:0px"> Send Feedback</h2></div>
					
				</div>
				
				<div class="modal-body">					
						 <!--  wrapper -->
<div id="wrapper">
<div class="panel-heading">  
<?php //include("validation/header.php");?>                    
<form id="formID" class="formular" method="post" action="" onsubmit="return validateForm(this);">
<table border="0" width="90%">
<tr>
<td><b>Name:</b></td>
<td>
<input type="text" onkeypress="return ValidateAlpha(event)"id="text" pattern="[a-zA-Z]{3,10}"  
name="fname" id="fname" style= "width: 74%;height:35px; margin-left:0px" required /></th></tbody>
</td>
</tr>
<tr>
<td><b>Email:</b> </td>
<td>
<input type="email"  name="email" id="email" style= "width: 74%;height:35px; margin-left:0px" required />
</td>
</tr>
<tr>  
<td><b>Comment:</b></td>
<td> <textarea name = "com" id="com" rows = "5" cols = "41" style= "width: 74%;" required ></textarea></td>
</tr>
 
<tr>
<td> </td>
<td><input type="submit" name="submit"value="Submit" style="background-color:gray;width:50px ">
<input type="reset" value="Clear"style="margin-left:20px;background-color:gray;width:50px"> </td></tr>
 </table>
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
</div>	
</div>
</div>	
</div>

<?php
include("connection/config.php");
	if(isset($_POST['submit'])){
		$nm = $_POST['fname'];
		$em = $_POST['email'];
		$com = $_POST['com'];
		
		$fe = mysql_query("Insert into feedback (feed_name,feed_email,comment,date) values('$nm','$em','$com',NOW())") or 
		  die("un able to insert data to feedback");
		 
		   echo '<strong>'.'<center>'."Feedback Sending Successfully!".'</center>'.'<strong>';
		   
	 
		    
		   }   
	?>
</div>
</td>
</tr>
</table>								
<?php
include 'footer.php';
?>