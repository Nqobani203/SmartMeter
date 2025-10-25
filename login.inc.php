<?php
session_start();
//submit button functionality
if(isset($_POST['submit'])){
    //collecting the data
    $meterID = $_POST['meterID'];
    $password = $_POST['Password'];

    if($meterID == "Admin" && $password="metermind2024"){
        $_SESSION['admin'] = "Admin";
        header("location:Admin-dash/admin-dash.php");
        exit();
    }
    $_SESSION['meterid'] = $meterID;
        //take to registering
    include "database/database.class.php";
    include "login.model.class.php";
    include "login.controller.class.php";

    $login = new LoginController ($password, $meterID);
    $login->loginUser();

}
else{
    echo "Incorrect credintials!";
}