<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>

<?php
include'nurseheader.php';
?>
   <td  style="border:0px solid #3366CC;border-radius:5px;">		
<table align="left" width="650px" height="400px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
<table  bgcolor="#F0F8FF" border="1" bordercolor="#000000"><td axis="3">
	  <?php
// include('home2.php');
 ?>

	    <meta  http-equiv="Content-Type" content="text/html;  charset=iso-8859-1"> 
	    <title>Search  Record from Collected Blood</title> 
	  </head> 
	  
	    <table width="300" height="200" align="center">
		 <caption><b><marquee behavior="alternate" direction="right"  bgcolor="#F0F8FF" scrollamount="1" width="300" height="36"> search collected blood </marquee></b></caption>
		<td> 
	   <p align = "center">You may search collect blood by <strong style="background-color: white">donor ID</strong></p> 
	    <form  method="post" action="search_collectblood.php?go"  id="searchform" target= "_self"> 
	  <br/>
		  <p align = "center"><input  type="text" name="DID" style="background-color: white" border="3" onKeyPress="return isNumberKey(event)"  required > </p><br/>
	      <p><input  type="submit" name="submit" value="Search" border="3">  
		  <input type="reset" value="Reset" border="3"   style="margin-left:10px" onClick="return confirm('Want to remove donor ID ?')"> </p>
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
include 'footer.php';
?>
<?php
}
?>