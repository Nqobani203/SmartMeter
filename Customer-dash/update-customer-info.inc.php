<?php
error_reporting(E_ERROR | E_PARSE);
$userid = $_GET['userid'];
if(isset($_POST['submit'])){
    //grab data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $password = $_POST['newpw'];
    $pwrep = $_POST['confirmpw'];
    
    include "database/database.class.php";
    include "update-customer-info.model.class.php";
    include "update-customer-info.controller.class.php";
    $update = new Updatecontr($name, $email, $mobile, $pwrep, $password, $address, $userid);
    //header("Location: test.php?username=".$name);
    $update->newInfo();
}
else
echo "error";



