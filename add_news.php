<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<?php
session_start();
if(!isset($_SESSION["sess_user"])){
} else {
include './Connection.php';
?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta http-equiv="Content-Type"
 content="text/html; charset=iso-8859-1">
  <title>Hibret Cinema</title>
  <link href="css/style.css" rel="stylesheet" type="text/css">
  <link href="css/left_item.css" rel="stylesheet" type="text/css" />
  <link href="css/hover_dropdown.css" rel="stylesheet" type="text/css" />
  <link href="css/Login-style.css" rel="stylesheet" type="text/css">
  <link href="css/component.css" rel="stylesheet" type="text/css" />
  <link href="css/admin_menu.css" rel="stylesheet" type="text/css" />

  <script src="js/jquery-1.12.1.min.js"></script>
  <script src="bootstrap-3.3.6-dist/bootstrap-3.3.6-dist/js/bootstrap.min.js"></script>

 <!--For the slide-->
  <link href="css/slide-style.css" rel="stylesheet" type="text/css" media="all" />
  <script src="js/jquery.min.js"></script>
  <script type="text/javascript" src="js/jquery.flexisel.js"></script>


<script>
$(document).ready(function(){
  $("#drop li").hover(
  function(){
    $(this).children('ul').hide();
    $(this).children('ul').slideDown('fast');
  },
  function () {
    $('ul', this).slideUp('fast');            
  });
});
</script>
  
  <script language="javascript">

  function ConfirmDelete()
  {
   var t = confirm('Are you sure you want to Delete?');
   if(!t)
   {
   alert(window.location='add_news.php');
    
   }
   else
   {
    return false;
   }
  }

    
function searchq(){
    
    var txtsearch=$("input[name='txtSearch']").val();
    $.post("searchNews.php",{searchVal:txtsearch},function(output){
        $("#output").html(output);
    });
}
</script>
  
  
  
  
</head>
<body>
<div class="wrapper">
  <div class="left-gap1"><img src="images/spacer.gif" alt="#" border="0"
 height="1" width="6" /></div>
  <div class="main">
  <!--Logo and login signup nav-area-->
 
    <div class="header">
      <div class="nav-area">
      <ul  id="drop" style="position: relative;z-index: 1;">
        <li class="user"><a href="#"><i class="fa fa-fw fa-user"></i><?=$_SESSION['sess_user'];?></a>
        <ul>
            <li><a href="#" data-toggle="modal" data-target="#changeUsername">Change Username</a></li>
            <li><a href="#" data-toggle="modal" data-target="#changePassword">Change Password</a></li>
            <li><a href="logout_modal.php">Logout</a></li>
        </ul>
        </li>
      </ul>
      </div>
      <div class="banner-area">
 <!----> <div class="more-reviews">
         <ul id="flexiselDemo2">
          <?php
		 
		 $query=mysql_query("select * from upload ") or die( mysql_error());
							while($row=mysql_fetch_array($query)){
								$image1=$row['image1'];
								$image2=$row['image2'];
								$image3=$row['image3'];
								$image4=$row['image4'];
								
								
							}
							?>
          <li><img src="slide-images/<?php echo $image1; ?>"alt=""/></li>
          <li><img src="slide-images/<?php echo $image2; ?>"/></li>
          <li><img src="slide-images/<?php echo $image3; ?>" alt=""/></li>
          <li><img src="slide-images/<?php echo $image4; ?>"alt=""/></li>
         </ul>
      <script type="text/javascript">
      $(window).load(function() {
      
        $("#flexiselDemo2").flexisel({
        visibleItems: 4,
        animationSpeed: 1000,
        autoPlay: true,
        autoPlaySpeed: 3000,       
        pauseOnHover: false,
        enableResponsiveBreakpoints: true,
        responsiveBreakpoints: { 
          portrait: { 
            changePoint:480,
            visibleItems: 2
          }, 
          landscape: { 
            changePoint:640,
            visibleItems: 3
          },
          tablet: { 
            changePoint:768,
            visibleItems: 3
          }
        }
      });
      });
      </script>
     
      </div>  
      </div>
    </div>
    <div class="mid" >
      
      <div class="mid-right" style="width: 1215px;  border-bottom: 3px solid #483C32; ">
     <div id='cssmenu'>
    <ul>
          <li><a href='add_movies.php'>Movies</a></li>
          <li><a href='add_schedule.php'>Schedule</a></li>
          <li class='active'><a href='add_news.php'>News</a></li>
          <li><a href='reservation_list.php'>Reservations</a></li>
		  <li><a href='updatenews.php'>Update Banner</a></li>
          <li><a href='GalaryPhotoUplode.php'>Gallary</a></li>
		  <li><a href='comment1.php'>Feed Back</a></li>
    </ul>
   </div>
     <br/>
 
      
        
      <div class="schedule_table">
       <div class="box"  style="width: 1198px">
        <div class="box-header with-border">
         <h4 class="box-title">News</h4>
         <input type="text" name="txtSearch" class="search-field" style="margin-left: 442px" 
		 placeholder="Search by Headline" onfocus="searchq();" onkeyup="searchq();" autofocus/>
             <button type="button" class="addBtn btn btn-primary" data-toggle="modal" data-target="#addNews">Add News</button>
        </div><!-- /.box-header -->
        <div id="output" class="box-body">

             <!--this is where the search takes place-->
             
             
      </div>
      </div>
      </div>
      
     
     </div>
    </div>
    
      
    
    <!-- Modal Change Password-->
    <div class="modal fade" id="changePassword" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Change Password</h4>
        </div>
        <div class="modal-body">
          <div class="form-box">
          <div class="box-header with-border">
            <h4 class="box-title">Fill The Required Fields</h4>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
          <div class="schedule-form">
              <form action="change_password.php" method="post">
                  <input type="hidden" name="urlp" value="<?php echo $_SERVER['PHP_SELF'];?>"/>
                <label>Current Password:</label><br/>
                <input type="password" name="old_pass" required="required"/><br/>           
                <label>New Password:</label><br/>
                <input type="password" name="new_pass" required="required"/><br/>
                <label>Confirm Password:</label><br/>
                <input type="password" name="con_pass" required="required"/><br/>
          </div>
          </div> 
        </div>
        </div>
        <div class="modal-footer">
          <input type="submit" name="save" value="Change" class="btn btn-primary" />
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              </form>
        </div>
      </div>
    </div>
  </div>
   
       <!-- Modal Change Username-->
    <div class="modal fade" id="changeUsername" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Change Username</h4>
        </div>
        <div class="modal-body">
          <div class="form-box">
          <div class="box-header with-border">
            <h4 class="box-title">Fill The Required Fields</h4>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
          <div class="schedule-form">
              <form action="change_username.php" method="post">
                  <input type="hidden" name="url" value="<?php echo $_SERVER['PHP_SELF'];?>"/>
                <label>Old Username:</label><br/>
                <input type="text" name="old_un" placeholder="Old Username" required="required"/><br/>           
                <label>New Username:</label><br/>
                <input type="text" name="new_un" placeholder="New Username" required="required"/><br/>
                <label>Password:</label><br/>
                <input type="password" name="pass" required="required"/><br/>
                
              
           </div>
          </div> 
         </div>
        </div>
        <div class="modal-footer">
          <input type="submit" name="save" value="Change" class="btn btn-primary" />
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </form>   
        </div>
      </div>
    </div>
  </div>

        <!-- Modal Add News-->
    <div class="modal fade" id="addNews" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">New News</h4>
        </div>
        <div class="modal-body">
                  <div class="form-box">
          <div class="box-header with-border">
            <h4 class="box-title">Fill The Required Fields</h4>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
          <div class="schedule-form">
              <form action="add_news_modal.php" method="post"> 
               <label>Date:</label><br/>
               <input type="date" name="date" value="<?php echo date("Y-m-d")?>" readonly required="required"/><br/>
               <label>Headline:</label><br/>
               <input type="text" name="headline" placeholder="Headline" required="required"/><br/>           
               <label>Detail:</label><br/>
               <textarea cols="59" rows="5" placeholder="Detailed news........." name="detail"></textarea><br/><br/> 
          </div>
          </div> 
         </div>
        </div>
        <div class="modal-footer">
          <input type="submit" name="save" value="Post" class="btn btn-primary" /> 
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
           </form>  
        </div>
      </div>
    </div>
  </div>
    
 

    <div class="footer">
       <p class="copyright"><center><h4>copy right&copy &nbsp;&nbsp;<?php echo date("Y");?>&nbsp;&nbsp;
	   <a href="www.dtu.edu.et">DTU Computer Science Students</a></h4>  </center> </p>
    </div>
  </div>
  <div class="right-gap1"><img src="images/spacer.gif" alt="#" border="0"
 height="1" width="6" /></div>
</div>
</body>
</html>
<?php
}
?>