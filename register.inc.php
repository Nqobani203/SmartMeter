<?php

if(isset($_POST['submit'])){
    if(isset($_POST['agree'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $meterID = $_POST['meterID'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    include "database/database.class.php";
    include "register.model.class.php";
    include "register.controller.class.php";
//    $this->setUser($this->name, $this->email, $this->meterID, $this->address, $this->password, $this->mobile);
//$signup = new SignupContr($name, $email, $adress, $password, $rpassword, $meterID, $mobile);


    $signup = new RegisterController($name, $email, $address, $password, $cpassword, $meterID, $mobile);
    $signup->registerUser();


    }
    else{
        header("Location:../login.php?accept_policy");
        exit();
    }
}
else{
    echo "error!!";
}
