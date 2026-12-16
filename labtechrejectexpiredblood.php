<?php
session_start();
include 'connection/config.php';
$ctrl = $_REQUEST['key'];
$SQL = "DELETE FROM blood WHERE Pack_no = '$ctrl'";
mysql_query($SQL);
mysql_close();
print "<script>location.href = 'viewexpiredblood.php'</script>";
?>