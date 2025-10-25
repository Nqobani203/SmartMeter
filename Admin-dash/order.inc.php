<?php

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $msg = $_POST['message'];

    include "../database/database.class.php";
    include "../Admin-dash/admin-dash.model.class.php";
    include "../Admin-dash/admin-dash.controller.class.php";
    
    $order = new AdminDashContoller();
    $order->placeOrder($name, $mobile, $email, $address, $msg);

}else{
    echo "error!";
}
