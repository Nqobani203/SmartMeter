<?php
if(isset($_POST['submit'])){
    include "../database/database.class.php";
    include "../Admin-dash/admin-dash.model.class.php";
    include "../Admin-dash/admin-dash.controller.class.php";
    $dash = new AdminDashContoller();
    $dash->addDevice();
}
else{
    echo "error!";
}