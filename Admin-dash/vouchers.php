<?php


session_start();
$admin_id = $_SESSION['admin'];
include "../database/database.class.php";
include "vouchers.model.class.php";
include "vouchers.controller.class.php";
$vouchers = new vouchersController();
$results = $vouchers->vouchers();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vouchers</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="vouchers.css">


</head>
<body>
    <main class="table">
        <section class="table__header">
            <h3>Table of Vouchers</h3>
        </section>
        <section class="table__body">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">VoucherID</th>
                    <th scope="col">Voucher Code</th>
                    <th scope="col">Amount</th>
                    <th scope="col">Type</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php

                //read fromeach row
                if($results){
                while($row = array_shift($results)){

                    $voucher_id = $row['voucher_id'];
                    $voucher_code = $row['voucher_code'];
                    $amount = $row['amount'];
                    $type = $row['type'];
                    $status = $row['status'];

                    echo'
                    <tr>
                    <th scope="row">'.$voucher_id.'</th>
                    <td>'.$voucher_code.'</td>
                    <td>'.$amount.'</td>
                    <td>'.$type.'</td>
                    <td>'.$status.'</td>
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