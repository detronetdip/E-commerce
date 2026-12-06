<?php
 require('../../../../utility/utility.php');
 if (!isset($_SESSION['IS_LOGIN_ADMIN'])) { http_response_code(403); exit; }
 $id=get_safe_value($con,$_POST['id']);
 $bs=get_safe_value($con,$_POST['val']);
 mysqli_query($con,"update product set bs='$bs' where id='$id'");
?>