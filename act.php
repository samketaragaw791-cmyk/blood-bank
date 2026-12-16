<?php
include 'connection/config.php';
if(isset($_GET['action']))
{
$status1=$_GET['action'];
$select=mysql_query("select * from account where Id='$status1'");
while($row=mysql_fetch_object($select))
{
$status_var=$row->action;
if($status_var=='Deactive')
{
$status_state=Active;
}
else
{
$status_state=Deactive;
}
$update=mysql_query("update account set action='$status_state' where Id='$status1' ");
if($update)
{
header("Location:activate.php");
}
else
{
echo mysql_error();
}
}
?>
<?php
}
?>