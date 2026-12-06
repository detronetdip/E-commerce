<?php
require('../../../../utility/utility.php');
if (!isset($_SESSION['IS_LOGIN_ADMIN'])) { http_response_code(403); exit; }
$oid=get_safe_value($con,$_POST['oid']);
$pid=get_safe_value($con,$_POST['pid']);
mysqli_query($con,"update order_detail set hover='1' where oid='$oid' and p_id='$pid'");
?>