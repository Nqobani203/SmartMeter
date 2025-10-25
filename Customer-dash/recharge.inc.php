<?php
session_start();
$meterid = $_SESSION['meterid'];
//and if condition for the submit button
if(isset($_POST['submit'])){
    //grab data
    $waterVoucher = $_POST['waterVoucher'];
    $eleVoucher = $_POST['eleVoucher'];
    //instantiate  controller
    include "../database/database.class.php";
    include "../Customer-dash/recharge.model.class.php";
    include "../Customer-dash/recharge.controller.class.php";
    $balances = new RechargeContr($meterid);
    $balances->topUp($meterid,$waterVoucher,$eleVoucher);
    header("Location:customer_dash.php?Success");
    exit();
    //exit();

}
else
echo "error";
?>
