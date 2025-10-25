<?php

include "../database/database.class.php";
include "../Admin-dash/admin-dash.model.class.php";
include "../Admin-dash/admin-dash.controller.class.php";

$dash = new AdminDashContoller();
$logs = $dash->getLogs();
$customers = $dash->getCustomers();
$orders = $dash->getOrders();
$messages = $dash->getMessages();
$devices = $dash->getDevices();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="../Admin-dash/admin-dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.1/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
</head>
<body>
    <div class="container">
        <!--aside section start-->
        <aside>
            <div class="top">
                <div class="logo">
                    <h2>Metermind <span class="danger">Technologies</span></h2>
                </div>
                <div class="close_btn" id="close_btn">
                    <span class="material-symbols-sharp">close</span>
                </div>
            </div>

            <div class="sidebar">
                <a href="#">
                    <span class="material-symbols-sharp">grid_view</span>
                    <h3>Dashboard</h3>
                </a>
                <a href="customers.php" class="active">
                    <span class="material-symbols-sharp">person_outline</span>
                    <h3>Customers</h3>
                </a>
                <a href="messages.php">
                    <span class="material-symbols-sharp">mail_outline</span>
                    <h3>Messages</h3>
                    <span class="msg_count"><?php echo $messages ?></span>
                </a>
              
              
                <a href="vouchers.php" class="active">
                    <span class="material-symbols-sharp">Barcode</span>
                    <h3>Vouchers</h3>
                </a>

                <a href="../logout.inc.php" class="active">
                    <span class="material-symbols-sharp">logout</span>
                    <h3>Logout</h3>
                </a>
            </div>
        </aside>
        <!--aside section end-->
        <!--main section start-->
        <main>
            <h1>Dashboard</h1>
            <div class="date">
                <input type="date">
            </div>

            <div class="insights">
                <!--reports--
                <div class="reports">
                    <div class="report_number"><h2>3</h2></div>
                    <span class="material-symbols-sharp">report_gmailerrorred</span>
                    <div class="middle">
                        <div class="left">
                            
                            <h1>Reports</h1>
                        </div>
                        <div class="progress">
                           
                        </div>
                    </div>
                    
                </div>
                --reports-->

                <!--devices-->
                <a href="meters.php">
                <div class="devices">
                    <div class="devices_number"><h2><?php echo $devices ?></h2></div>
                    <span class="material-symbols-outlined">hard_drive</span>
                    <div class="middle">
                        <div class="left">
                            <h3></h3>
                            <h1>Devices</h1>
                        </div>
                        <div class="progress">
                            
                           
                        </div>
                    </div>
                   
                </div>
                </a>
                <!--devices-->

                <!--Income-->
                <a href="orders.php">
                <div class="orders">
                    <div class="orders_number"><h2><?php echo $orders ?></h2></div>
                    <span class="material-symbols-outlined">remove_shopping_cart</span>
                    <div class="middle">
                        <div class="left">
    
                            <h1>Orders</h1>
                        </div>
                    </div>
                   
                </div>
                </a>
                <!--end selling-->
            </div>
         <!--end inside-->
        <!--recent order-->
         <div class="Recent_order">
            <h1>Logs</h1>
            <table>
                <thead>
                    <tr>
                        <th scope="col">Record number</th>
                        <th scope="col">Meter Id</th>
                        <th scope="col">Water Consumption</th>
                        <th scope="col">Electricty Consumption</th>
                        <th scope="col">Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($logs){
                            while($row = array_shift($logs)){
                            $record_id = $row ['recordID'];
                            $meter_id = $row ['meterID'];
                            $watercons = $row ['wat_cons'];
                            $eleccons = $row ['ele_cons'];
                            $update_time = $row ['update_time'];

                            echo '<tr>
                            <td>'.$record_id.'</td>
                            <td>'.$meter_id.'</td>
                            <td>'.$watercons.'</td>
                            <td>'.$eleccons.'</td>
                            <td>'.$update_time.'</td>
                            </tr>';
                            }
                        }
                        ?>
                </tbody>
            </table>
        </div>
        <!--end recent order-->
        </main>
        <!--main section end-->
        <!--right section start-->
        <div class="right">
           <div class="top">

            <button id="menu_bar">
                <span class="material-symbols-sharp">menu</span>
            </button>
            <div class="theme-toggle">
                <span class="material-symbols-sharp active">light_mode</span>
                <span class="material-symbols-sharp">dark_mode</span>
            </div>
            <div class="profile">
                <div class="info">
                    <p><b>Emkay</b></p>
                    <small class="text-muted"></small>
                </div>
                <div class="profile-photo">
                    <img src="metermind8.jpg" alt="">
                </div>
            </div>
           </div>
         <!--
           <div class="recent_updates">
            <h2>Recent Updates</h2>
            <div class="updates">

            <div class="update">
                <div class="profile-photo">
                    <img src="metermind8.png" alt="">
                </div>
                <div class="message">
                    <p><b>Nqobani</b> recived his order</p>
                </div>
            </div>

            <div class="update">
                <div class="profile-photo">
                    <img src="metermind8.png" alt="">
                </div>
                <div class="message">
                    <p><b>kusaselihle</b> recived his order</p>
                </div>
            </div>

            <div class="update">
                <div class="profile-photo">
                    <img src="metermind8.png" alt="">
                </div>
                <div class="message">
                    <p><b>Mxolisi</b> recived his order</p>
                </div>
            </div>

            <div class="update">
                <div class="profile-photo">
                    <img src="metermind8.png" alt="">
                </div>
                <div class="message">
                    <p><b>Afsaana</b> recived her order</p>
                </div>
            </div>
           </div>
        </div>
           </div>
        </div>
                    -->
        <!--right section end-->
        </div>
    </div>
    <script src="ascript.js"></script>
</body>
</html>