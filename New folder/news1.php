<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<?php
session_start();
include './Connection.php';
?>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
  <title>Hibret Cinema</title>
  <link href="css/style.css" rel="stylesheet" type="text/css">
  <link href="css/left_item.css" rel="stylesheet" type="text/css" />
  <link href="css/hover_dropdown.css" rel="stylesheet" type="text/css" />
  <link href="css/Login-style.css" rel="stylesheet" type="text/css">
  <script src="js/jquery-1.12.1.min.js"></script>
  <script src="bootstrap-3.3.6-dist/bootstrap-3.3.6-dist/js/bootstrap.min.js"></script>

 <!--For the slide-->
  <link href="css/slide-style.css" rel="stylesheet" type="text/css" media="all" />
  <script src="js/jquery.min.js"></script>
  <script type="text/javascript" src="js/jquery.flexisel.js"></script>

</head>
<body>
<div class="wrapper">
  <div class="left-gap1"><img src="images/spacer.gif" alt="#" border="0"
 height="1" width="6" /></div>
  <div class="main">
  <!--Logo and login signup nav-area-->
 
    <div class="header">
      <div class="nav-area">
       <?php
        if (isset( $_SESSION['sess_user'])){
           include './afterLogin.php';
        }else{
           include './beforLogin.php';
        }  
       ?>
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
    <div class="mid">
	<a href="index.php"><h1><u>Back  to home</u></h1></a>
    <div class="mid-right" style="width: 1215px;  border-bottom: 3px solid #483C32; ">
          <h1>News</h1>
		 
         <?php
          $newssql=  mysql_query("SELECT * FROM `news` ORDER BY `Date` DESC");
          while ($newsData=  mysql_fetch_assoc($newssql)){
              $date=$newsData['Date'];
              $Headline=$newsData['Headline'];
              $news=$newsData['News'];
         
         ?>
          <div style="margin-left: 20px;margin-top: 40px;">
          <h2>Date: <?php echo $date?></h2>
          <h4>Headline: <?php echo $Headline?></h4>
          <h4>News: <?php echo $news?> </h4>
          </div> 
          <?php
           }
          ?>
      </div>
    </div>
   
     <!----------------Login Modal---------------->
 <div class="modal fade" id="login" role="dialog">
    <div class="modal-dialog" style="width: 390px;">
     <div class="modal-content">
        <div class="modal-header"> 
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Login</h4>
        </div>
        <div class="login">
            <form action="Login_modal.php" method="post">
<input type="hidden" name="urllogin" value="<?php echo $_SERVER['PHP_SELF'];?>"/>
                <label>Username:</label><br/>
                <input type="text" name="username" required="required"/><br/>
                <label>Password:</label><br/>
                <input type="password" name="password" required="required"/><br/>
               
                <label><a href="#" data-toggle="modal" data-target="#ForgetPassword">Forgot Password</a></label>
             
            </div>
        <div class="modal-footer">
         <input type="submit" name="login" value="Login" class="btn btn-primary" />
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
             </form>
        </div>
      </div>
    </div>
  </div>
<!---------------------------------------------->
<!----------------------------------------------------->
<div class="modal fade" id="ForgetPassword" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Reset Password</h4>
        </div>
        <div class="modal-body">
          <div class="form-box">
          <div class="box-header with-border">
            <h4 class="box-title">Enter Your Username</h4>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
          <div class="schedule-form">
              <form action="resetPassword.php" method="post">
                  <input type="hidden" name="urlc" value="<?php echo $_SERVER['PHP_SELF'];?>"/>
                 <input type="text" name="username" required="required"/><br/>           
           </div>
          </div> 
        </div>
        </div>
        <div class="modal-footer">
          <input type="submit" name="save" value="Reset" class="btn btn-primary" />
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
              </form>
        </div>
      </div>
    </div>
  </div>
<!----------------------------------------------------------->

    <div class="footer">
	<p class="copyright"><center><h4>copy right&copy &nbsp;&nbsp;<?php echo date("Y");
	  ?>&nbsp;&nbsp;<a href="www.dtu.edu.et">DTU Computer Science Students</a></h4>  </center> </p>
    </div>
 </div>
  <div class="right-gap1"><img src="images/spacer.gif" alt="#" border="0"
 height="1" width="6" /></div>
</div>
</body>
</html>
