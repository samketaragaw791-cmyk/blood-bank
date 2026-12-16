<?php
include './Connection.php';
if(isset($_POST['searchVal'])or die('no text found')){
    $searchq=$_POST['searchVal'];
      $searchq=  preg_replace("#[^0-9a-z]#i", "", $searchq);
    if(strlen($searchq)>0){
   
    $query=  mysql_query("select * from News where Headline LIKE '%$searchq%'") or die('error'.  mysql_error());
    $count=  mysql_num_rows($query) ;
    if($count==0){
        echo 'There was no search results';
        
    } else {
        ?>
  <form action="edit_news_modal.php" method="post">   
        <table width="831" border="1">
          <tr>
          <th width="21" style="width: 10px">#</th>
          <th width="164">Date</th>
          <th width="100">Headline</th>
          <th width="102">Detail</th>
          <th width="113">Manage</th>
          </tr>
              <?php
        $num=0;
    while ($data=  mysql_fetch_assoc($query)) {
        $num++;
        $data_newsID=$data['ID'];
        $data_headline=$data['Headline'];
        $data_news=$data['News'];
        $data_Date=$data['Date'];
       
        ?>
          <tr>
          <td><?php echo $num?></td>
          
          <td><?php echo $data_Date;?></td>
          <td><?php echo $data_headline?></td>
          <td><?php echo $data_news?></td>
          <td>

                 <!--<a class="btn btn-info btn-sm"  data-toggle="modal" href="#EditNews<?php  echo $data_newsID;?>" >Edit</a>-->
                   <a class="btn btn-info btn-sm"  data-toggle="modal" href="editNews.php?id=<?php  echo $data_newsID;?>" data-target="#EditNews" >Edit</a>
</form>
                  <form action="DeleteNews.php" method="POST" style="display: inline">
                  <input type="hidden" name="newsID" value="<?php echo $data_newsID;?>"/>
                  <input type="submit" value="Delete" name="deleteNews" class="btn btn-danger btn-sm" onclick="ConfirmDelete()"/>
              </form>
          </td>
          </tr>
             
            <div class="modal fade" id="EditNews" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        </div> <!-- /.modal-content -->
    </div> <!-- /.modal-dialog -->
</div> <!-- /.modal -->
             
            <?php
}
?>
        </table>  

<?php
    }
    }  else {
        
$query="SELECT * FROM `news`";
if($exQuery=  mysql_query($query) or die(mysql_error()) ){
    
    ?>  
<form action="edit_news_modal.php" method="post">
         <table width="831" border="1">
          <tr>
          <th width="21" style="width: 10px">#</th>
          <th width="164">Date</th>
          <th width="100">Headline</th>
          <th width="102">Detail</th>
          <th width="113">Manage</th>
          </tr>
              <?php
        $num=0;
    while ($data=  mysql_fetch_assoc($exQuery)) {
        $num++;
        $data_newsID=$data['ID'];
        $data_headline=$data['Headline'];
        $data_news=$data['News'];
        $data_Date=$data['Date'];
       
        ?>
          <tr>
          <td><?php echo $num?></td>
          
          <td><?php echo $data_Date;?></td>
          <td><?php echo $data_headline?></td>
          <td><?php echo $data_news?></td>
          <td>

            <a class="btn btn-info btn-sm"  data-toggle="modal" href="editNews.php?id=<?php  echo $data_newsID;?>" data-target="#EditNews" >Edit</a>

</form>
                  <form action="DeleteNews.php" method="POST" style="display: inline">
                  <input type="hidden" name="newsID" value="<?php echo $data_newsID;?>"/>
                  <input type="submit" value="Delete" name="deleteNews" class="btn btn-danger btn-sm" onclick="ConfirmDelete()"/>
              </form>
          </td>
          </tr>
             
               
            <div class="modal fade" id="EditNews" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        </div> <!-- /.modal-content -->
    </div> <!-- /.modal-dialog -->
</div> <!-- /.modal -->
            <?php
}
?>
        </table>

               <?php
}

    }
}          
?>
