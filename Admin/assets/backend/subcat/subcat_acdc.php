<?php
    require('../../../../utility/utility.php');
    if (!isset($_SESSION['IS_LOGIN_ADMIN'])) { http_response_code(403); exit; }
    $id=get_safe_value($con,$_POST['id']);
    $status=get_safe_value($con,$_POST['status']);
    $q="update subcategories set status='$status' where id='$id'";
    if(mysqli_query($con,$q)){
    echo 1;
    }else{
    echo 0;
    }
?>