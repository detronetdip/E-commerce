<?php
require('../../../../utility/utility.php');
if (!isset($_SESSION['IS_LOGIN_ADMIN'])) { http_response_code(403); exit; }
$id=get_safe_value($con,$_POST['id']);
$q="delete from subcategories where id='$id'";
mysqli_query($con,$q);
mysqli_query($con,"delete from commission where scat_id='$id'");
?>