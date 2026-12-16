<?php
session_start();
if(!isset($_SESSION["sess_user"])){
	header("location:index.php");
} else {
include 'connection/config.php';
?>

<?php
include 'administratorpageheader.php';
?>	
<table align="left" width="650px" height="500px" bgcolor="white" style="margin-left:20px;border-radius:25px;">
   <tr>
      <td align="center" >
         <div class="modal-header">
          <h4 class="modal-title">Add news</h4>
        </div>
        <div class="modal-body">
   
          <!--div class="box-header with-border">
            <h4 class="box-title">Fill The Required Fields</h4>
          </div-->
          <br/><br/>
          <div class="box-body">
  
              <form action="addnewsmodal.php" method="post"> 
               <label>Date:</label><br/>
               <input type="date" name="date" style="width:350px" value="<?php echo date("Y-m-d")?>" readonly required="required"/><br/>
               <label>Headline:</label><br/>
               <input type="text" name="headline" placeholder="Headline" style="width:350px" required="required"/><br/>           
               <label>Detail:</label><br/>
               <textarea cols="59" rows="5" placeholder="Detailed news........." name="detail" style="width:350px" required="required"></textarea><br/><br/> 
        
 <input type="submit" name="save" value="Post" class="btn btn-primary" /> 
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </form>  
        </div>
  
          
     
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