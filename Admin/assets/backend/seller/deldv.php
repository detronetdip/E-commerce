<?php
 require('../../../../utility/utility.php');
 if (!isset($_SESSION['IS_LOGIN_ADMIN'])) { http_response_code(403); exit; }
 $id=get_safe_value($con,$_POST['id']);
    $qyery="delete from delivery_boy where id='$id'";
    mysqli_query($con,$qyery);
?>