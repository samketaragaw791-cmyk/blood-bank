<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>
<?php
include'stockheader.php';
?>
   <td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
<div class="mid-right" style=" width:650px; height:550px; border-bottom: 1px solid #483C32;		
	margin-left:0%;
		border:solid 4px #dldbeg;
		overflow:scroll;
		overflow-x:scroll; ">	
          <h1>Comments</h1>
         <?php
          $newssql=  mysql_query("SELECT * FROM `feedback` ORDER BY `date` DESC");
          while ($newsData=  mysql_fetch_assoc($newssql)){
              $date=$newsData['date'];
              $from=$newsData['feed_name'];
              $com=$newsData['comment'];
              $add=$newsData['feed_email'];
         ?>
          <div style="margin-left: 20px;margin-top: 40px;">
          <h2 style="color:black;text-align:left;"> <?php echo $date?></h2>
          <h4 style="color:black;text-decoration:underline;text-align:left">From <?php echo $from?></h4>
          <h5 style="text-align:left;"><?php echo $from?> says that: <?php echo $com?> </h5>
 
<h5 style="text-align:left;">Email address: <?php echo $add?> </h5>
  </div> 
          <?php
           }
          ?>
      </div>
</td>
</tr>
</table>	
<?php
include 'footer.php';
?>
<?php
}
?>