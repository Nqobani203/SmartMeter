<?php

if(isset($_GET['id'])){
        $id = $_GET['id'];
        include "../database/database.class.php";
        include "../Admin-dash/admin-dash.model.class.php";
        include "../Admin-dash/admin-dash.controller.class.php";
        $dash = new AdminDashContoller();
        $dash->deleteDevice($id);
}
