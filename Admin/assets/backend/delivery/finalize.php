<?php
require('../../../../utility/utility.php');
if (!isset($_SESSION['IS_LOGIN_ADMIN'])) { http_response_code(403); exit; }
$oid=get_safe_value($con,$_POST['oid']);
mysqli_query($con,"update orders set ptu='1' where id='$oid'");
?>