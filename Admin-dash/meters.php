<?php
session_start();
$admin_id = $_SESSION['admin'];
include "../database/database.class.php";
include "../Admin-dash/admin-dash.model.class.php";
include "../Admin-dash/admin-dash.controller.class.php";
$dash = new AdminDashContoller();
$meters = $dash->getMeters();
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Metering Devices</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" href="meters.css">


</head>
<body>
    <main class="table">
            <section class = "table__header">
                <h3>Table of Smart Meters</h3>
                <form action="create.php" method="post">
                 <button class="btn btn-primary btn-sm" role="button" name="submit">Add Meter</button>
                 </form>
            </section>
            <section calss="table__body">
            <table class="table">
    <thead>
            <tr>
                <th scope="col">MeterID</th>
                <th scope="col">ownerID</th>
                <th scope="col">Water Status</th>
                <th scope="col">Electricity Status</th>
                <th scope="col">Top Up Water</th>
                <th scope="col">Top Up Electricity</th>
                <th scope="col">Water Balance</th>
                <th scope="col">Electricity Balance</th>
                <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                //read fromeach row
                if($meters){
                while($row = array_shift($meters)){
                    $meter_id = $row['meterID'];
                    $owner_id = $row['ownerID'];
                    $wat_status = $row['status_wat'];
                    $ele_status = $row['status_ele'];
                    $topup_wat = $row['topup_wat'];
                    $topup_ele = $row['topup_ele'];
                    $water_balance = $row['bal_wat'];
                    $electricity_balance = $row['bal_ele'];
                    echo' <tr>
                    <th scope="row">'.$meter_id.'</th>
                    <td>'.$owner_id.'</th>
                    <td>'.$wat_status.'</td>
                    <td>'.$ele_status.'</td>
                    <td>'.$topup_wat.'</td>
                    <td>'.$topup_ele.'</td>
                    <td>'.$water_balance.'</td>
                    <td>'.$electricity_balance.'</td>
                    <td><button class="btn btn-danger btsn-sm type="submit"><a href="delete.php?id='.$meter_id.'">Delete</a></button></td>
                    </tr>';
                }
            }
                ?>
               
            </tbody>
        </table>
                  </section>
    </main>
</body>
</html>