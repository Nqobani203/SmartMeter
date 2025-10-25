<?php
session_start();
$admin_id = $_SESSION['admin'];
include "../database/database.class.php";
include "../Admin-dash/admin-dash.model.class.php";
include "../Admin-dash/admin-dash.controller.class.php";
include "../Admin-dash/orders.controller.class.php";
$dash = new OrdersController();
$orders = $dash->orders();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Table of Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" href="orders.css">


</head>
<body>
    <main class="table">
        <section class="table__header">
            <h3>Table of Orders</h3>
        </section>
        <section class="table__body">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Order ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Address</th>
                    <th scope="col">Message</th>
                    <th scope="col">receipt Time</th>
                </tr>
            </thead>
            <tbody>
                <?php

                //read fromeach row
                if($orders){
                while($row = array_shift($orders)){

                    $order_id = str_pad($row['order_id'], 3, '0', STR_PAD_LEFT);
                    $name = $row['name'];
                    $email = $row['email'];
                    $mobile = $row['mobile'];
                    $address = $row['address'];
                    $message = $row['message'];
                    $recipt_time = $row['reciept_time'];


                    echo'
                    <tr>
                    <th scope="row">'.$order_id.'</th>
                    <td>'.$name.'</td>
                    <td>'.$email.'</td>
                    <td>'.$mobile.'</td>
                    <td>'.$address.'</td>
                    <td>'.$message.'</td>
                    <td>'.$recipt_time.'</td>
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