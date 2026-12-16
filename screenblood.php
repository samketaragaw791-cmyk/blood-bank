<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>

<?php
 include 'labtechheader.php';
 ?>
<td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
<?php
error_reporting(1);
include("connection/config.php");
/*$date1=date("Y-m-d");
$sql2="select * from blood ";
$up=mysql_query($sql2);
if(mysql_num_rows($up)>=1)
{
while($row=mysql_fetch_array($up))
{
$pack=$row['Pack_no'];
$exdate=$row['Expire_date'];
 if(strtotime($date1)>=strtotime($exdate))
 {
echo "<script>alert('The pack number {$pack} blood is expired, please rejet this expired blood.')</script>"; 
 }
}	
} */
$tod=date("Y-m-d");
$sql2="select * from blood";
$recordfound=mysql_query($sql2);
while($row=mysql_fetch_array($recordfound))
{
$bdate=$row['Expire_date'];
if($tod>=$bdate)
{
$sql1="Update blood set Blood_status='Expired' where Expire_date='$bdate'";
$updated=mysql_query($sql1);
}
}
if (isset($_POST["screen"]))
{
$did = $_POST["did"];
$bt = $_POST["btype"];
$rh = $_POST["rh"];
$hiv = $_POST["hiv"];
$hb = $_POST["hb"];
$hc = $_POST["hc"];
$ma = $_POST["ma"];
$ot = $_POST["ot"];
$cs = $_POST["cs"];
$su = $_POST["su"];
$sd = $_POST["sd"];
$ed = $_POST["ed"];
$sb = $_POST["sb"];
$re = $_POST["re"];

$tod=date("Y-m-d");
$sql2="select * from blood";
$recordfound=mysql_query($sql2);
while($row=mysql_fetch_array($recordfound))
{
$bdate=$row['edate'];
if($tod==$bdate)
{
$sql1="Update blood set Blood_status='Expired' where Ex_date='$bdate'";
$updated=mysql_query($sql1);
}
}
 
$bstatus= 'Available';
$bstatus1= 'Expired';
//$status="YES";
$Today=date("Y-m-d");
$NewDate=date("Y-m-d", strtotime("+35 days"));

		$date=date("d");
		$month=date('M');
		$year=date('Y');

$sql="Insert into blood values('$pid','$did','$bt','$rh','$sd','$ed','$su','$bstatus')";
$inserted=mysql_query($sql);


   
$query="INSERT INTO screenblood(DID,Blood_type,Rh,HIV,Hep_B,Hep_C,Malaria,Others,
Current_status,Screen_date,Expire_date,Screen_By,Remark) 
VALUES('$did','$bt','$rh','$hiv','$hb','$hc','$ma','$ot','$cs','$sd','$ed','$sb','$re')";
$rs=mysql_query($query);
if (!(($rs) and ($inserted)))
{
echo "<div id=error><img src=' Image/err.png' height='20px'width='30px'/>data Insertion failed</div>".mysql_error();            
}
else
{
echo  "<div id=success><img src='Image/success.jpg' height='20px'width='50px'/> You screen and register collected blood successfully!</div> ";
echo' <meta content="20;screenblood.php" http-equiv="refresh" />'; 
}
 $re = mysql_query("SELECT * FROM `blood`");
   if($count=  mysql_num_rows($re)>0){
       if($data=  mysql_fetch_assoc($re)){	   
           $exdate=$data['Expire_date'];
           //$date=$data['Registration_date'];
           //if(strtotime(date("Y/m/d")) < strtotime($exdate)) echo "Active"; else { echo "Expired";} 
		   if(strtotime(date("Y/m/d")) >= strtotime($exdate))
	$re1 = mysql_query("update `blood` set Blood_status='Expired' where Blood_status='Availabe' ");   
   } 
   }
}
mysql_close($conn);
?>	
<div id="contentcenter" style="width:650px;height: 530px; 
		margin-left:0%;
		border:solid 4px #dldbeg;
		overflow:scroll;
		overflow-x:scroll;">
 <h1 style=" height:1px;margin-top:10px"><font size=3 color=green>
  Screen blood </font></h1><br>
   
    <form id="f1" name="f1"   method="post" action="">
	  
	     <table style="margin-top:0px"> 	        
			 <tr>
	           <th style="align:left">Donor ID</th>
			   <td><input type="text" name="did" style= "margin-left:100px;width:75%;height:45px"  required >
			    </td>
               
	        </tr> 	        
			 
			<tr>
	           <th style="align:left">Blood type</th>
			   <td><select name="btype" style= "margin-left:100px;width:75%;height:45px"  required >
			   <option></option>
			    <option>A+</option>
			          <option>A-</option>
			          <option>B+</option>
			          <option>B-</option>
			          <option>AB+</option>
			          <option>AB-</option>
					  <option>O+</option>
			          <option>O-</option>
			   </select></td>
	        </tr> 
			<tr>
	           <th style="align:left">Rh </th>
               <td>  <select id="rh" name="rh" style= "margin-left:100px;width:75%;height:45px" 
				  required >
                      <option> </option>
			          <option>Rh+</option>
			          <option>Rh-</option>
			      </select></td>
	        </tr> 
	         <tr>
	           <th style="align:left">HIV </th>
               <td>  <select id="hiv" name="hiv" style= "margin-left:100px;width:75%;height:45px" 
				  required >
                      <option> </option>
			          <option>positive</option>
			          <option>negative</option>
			      </select></td>
	        </tr> 
			<tr>
	           <th style="align:left">Hep-B </th>
               <td>  <select id="hb" name="hb" style= "margin-left:100px;width:75%;height:45px" 
				  required >
                      <option> </option>
			          <option>pure</option>
			          <option>infected</option>
			      </select></td>
	        </tr> 
	         <tr>
	           <th style="align:left">Hep-C </th>
               <td>  <select id="hc" name="hc" style= "margin-left:100px;width:75%;height:45px" 
				  required >
                      <option> </option>
			          <option>pure</option>
			          <option>infected</option>
			      </select></td>
	        </tr>
<tr>
	           <th style="align:left">Malaria </th>
               <td>  <select id="ma" name="ma" style= "margin-left:100px;width:75%;height:45px" 
				  required >
                      <option> </option>
			          <option>pure</option>
			          <option>infected</option>
			      </select></td>
	        </tr> 
	          
            <tr>
	           <th style="align:left">Current status </th>
               <td>  <select id="cs" name="cs" style= "margin-left:100px;width:75%;height:45px" 
				  required >
                      <option> </option>
			          <option>safe</option>
			          <option>unsafe</option>
			      </select></td>
	        </tr> 			
            <tr>
	           <th style="align:left">Small unit </th>
               <td>  <select id="su" name="su" style= "margin-left:100px;width:75%;height:45px" 
				  required >
                      <option> </option>
			          <option>350</option>
			          <option>450</option>
			      </select></td>
	        </tr> 						
		    <tr>
		       <th style="align:left">Screened date </th>
               <td><input type="date"  name="sd" id="sd" style= "margin-left:100px;width:74%;height:35px"  
			   value="<?php echo date("Y-m-d")?>" readonly required="required"></td>
	        </tr> 
            <tr>
		       <th style="align:left">Expired date </th>
               <td><input type="date"  name="ed" id="ed" value="<?php echo date("Y-m-d", strtotime("+35 days"));?>" readonly required="required"
			   style= "margin-left:100px;width:74%;height:35px"></td>
	        </tr> 			
			<tr>
		       <th style="align:left">Screened by </th>
               <td><input type="text" onkeypress="ValidateAlpha(event)" pattern="[a-zA-Z]{3,20}"
			   name="sb" id="sb" style= "margin-left:100px;width:74.5%;height:35px" value="<?php $user=$_SESSION["sess_user"]; echo "$user"; ?>" required readonly ></td>
	        </tr>  
			 
             <tr></tr>
			 <tr></tr>
			 <tr></tr>
			 <tr>
	         <td></td><td> <input type="submit" name="screen" value="Screen" id="screen" 
			 style="color:white;background-color:gray;width:80px;margin-left:100px" onclick="return valid(this.form);"  /> 
            <input type="reset" name="clear" id="clear" style="background-color:gray;margin-left:10px;width:80px" value="Clear" ></td></tr>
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
</td>
</tr>
</table>	
<?php
include 'footer.php';
?>
<?php
}
?>