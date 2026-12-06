<?php
 require('../../../../utility/utility.php');
 if (!isset($_SESSION['IS_LOGIN_ADMIN'])) { http_response_code(403); exit; }
 $id=get_safe_value($con,$_POST['id']);
 mysqli_query($con,"delete from witdraw_req where s_id='$id'");
 $msg="Witdraw Rejected";
 mysqli_query($con,"insert into seller_w_msg(s_id,cod,msg,balance) values('$id','0','$msg','0')");
?>