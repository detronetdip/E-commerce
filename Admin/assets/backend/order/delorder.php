<?php
require('../../../../utility/utility.php');
if (!isset($_SESSION['IS_LOGIN_ADMIN'])) { http_response_code(403); exit; }
$id=get_safe_value($con,$_POST['id']);
mysqli_query($con,"delete from orders where o_id='$id'");
mysqli_query($con,"delete from order_detail where order_id='$id'");
?>