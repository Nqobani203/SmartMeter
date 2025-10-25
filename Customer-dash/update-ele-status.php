<?php
session_start();
$meterid = $_SESSION['meterid'];
include "../database/database.class.php";
include "../Customer-dash/customer_dash.model.class.php";
include "../Customer-dash/customer_dash.controller.class.php";
$balances = new CustomerDashController($meterid);
$stat = $_POST['status'];
if($stat=="Electricity Bal. Status: ON"){
    $balances->setOFFEle($meterid);
    echo "Electricity Bal. Status: OFF";
}
else{
    $balances->setONEle($meterid);
    echo "Electricity Bal. Status: ON";
    }
?>