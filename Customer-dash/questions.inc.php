<?php
session_start();
$meterid = $_SESSION['meterid'];
include "../database/database.class.php";
include "../Customer-dash/update-customer-info.model.class.php";
include "../Customer-dash/update-customer-info.controller.class.php";
include "../Customer-dash/questions.model.class.php";
include "../Customer-dash/questions.controller.class.php";
//include "../Customer-dash/customer_dash.controller.class.php";
//include "../Customer-dash/customer_dash.model.class.php";

$update = new UpdateController($meterid);
$results=$update->getUserInfor($meterid);
$name = $results[0]["name"];
$email = $results[0]["email"];
$mobile = $results[0]['mobile'];
$address= $results[0]["address"];
$userid= $results[0]["user_id"];
if(isset($_POST['submit'])){
    //collect data
$message = $_POST['msg'];
$msg = new SendMsgController($meterid, $userid, $name, $message);
$msg->sendDM($meterid, $userid, $name, $message);

}
?>