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
      <link href="stylesheets/user_styles.css" rel="stylesheet" type="text/css" media="screen" />
      <link rel="Stylesheet" type="text/css" href="setting1.css"> 
    	  	    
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
	  <li><a href="#"title="Create Account" style="color:blue">Donor</a>
      <ul>
      <li><a href ="donorregister.php" style="height:35px">Register</a></li>
	  <li><a href =" donationrequest.php" style="height:35px">Send request</a></li>
	  <li><a href =" " style="height:35px">View appointment</a></li>
 
	  </ul>
	  </li>
	  
	  <li><a href="sendfeedback.php" style="color:blue;">Feedback</a></li> 
	  <li><a href="help/donorusermanual.pdf" style="color:blue;">Help</a></li> 	  
	   <li><a href="#"title="Create Account" style="color:blue">Language</a>
      <ul>
	  <li><a href="viewappointment.php" style="height:35px">English</a></li>
	  <li><a href="viewappointmentA.php" style="height:35px">አማርኛ</a></li>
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
<div id="contentcenter" style="width:650px;height: 530px; 
		margin-left:0%;
		border:solid 4px #dldbeg;
		overflow:scroll;
		overflow-x:scroll;">
<?php
include 'connection/config.php';
if (isset($_POST["submit"]))
{
$did = $_POST["DID"];
   $result = mysql_query("SELECT * FROM `appointment` where DID='$did'");
   $row=mysql_num_rows($result);
   if($row==0){
echo"<script> alert('There is no appointed person in the donor id {$did}!');</script>"; 
	  echo "<script>window.location='viewappointmentdonor.php';</script>";
   }
   else{
   echo "<h2 align=center> The appointment date and time </h2>";
  print("<br><br>");
   print( "<table border='1' align='center' bgcolor='' width='90%' border-collapse=collapse>");
   print("<tr class=table-head>");
   print("<th width=100>Request number </th>");
   print("<th width=100>Donor ID</th>");
   print("<th width=50>Appointed camp</th>");
   print("<th width=50>Appointed time</th>");
   print("<th width=100>Appointed date</th>");
   print("<th width=100>Appointed by</th>");
   while($row = mysql_fetch_array($result))
     {
      print ("<tr align=center height=40>");
      print ("<td>" . $row['Req_no'] . "</td>");
      print ("<td>" . $row['DID'] . "</td>");
	  print ("<td>" . $row['Appo_camp'] . "</td>");
      print "<td>" . $row['Appo_time'] . "</td>";
	  print "<td>" . $row['Appo_date'] . "</td>";
	  print ("<td>" . $row['Appo_by'] . "</td>");
      print( "</tr>");
        }
    print("</table>");
}}
    mysql_close();

	?></div>  
       </td>
    </tr>
</table>
<?php
include 'footer.php';
?>