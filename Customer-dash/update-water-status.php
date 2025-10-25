<?php
session_start();
$meterid = $_SESSION['meterid'];
include "../database/database.class.php";
include "../Customer-dash/customer_dash.model.class.php";
include "../Customer-dash/customer_dash.controller.class.php";
$balances = new CustomerDashController($meterid);
$stat = $_POST['status'];
if($stat=="Water Bal. Status: ON"){
    $balances->setOFFWater($meterid);
    echo "Water Bal. Status: OFF";
}
else{
    $balances->setONWater($meterid);
    echo "Water Bal. Status: ON";
    }
?>