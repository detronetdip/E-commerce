<?php
require('../../../../utility/utility.php');
if (!isset($_SESSION['IS_LOGIN_ADMIN'])) { http_response_code(403); exit; }
$id=get_safe_value($con,$_POST['id']);
$cid=get_safe_value($con,$_POST['cid']);
$cname=get_safe_value($con,$_POST['couriername']);
mysqli_query($con,"update order_detail set status='Shipped',shipping_id='$cid',ship_name='$cname' where id='$id'");
?>