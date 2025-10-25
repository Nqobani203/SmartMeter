<?php

$meterID = $_GET['meterid'];
//call function to get owner'a information
include "../database/database.class.php";
include "update-customer-info.model.class.php";
include "update-customer-info.controller.class.php";
$update = new UpdateController($meterID);
$results=$update->getUserInfor($meterID);
$name = $results[0]["name"];
$email = $results[0]["email"];
$mobile = $results[0]['mobile'];
$address= $results[0]["address"];
$userid= $results[0]["user_id"];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="update-customer-info.css">
    <title>Update Profile</title>
</head>
<body>
    <div class="container">
        <div class="title">Update Profile</div>
        <form action="update-user-info.inc.php?userid=<?php echo $userid ?>" method="post">
            <div class="user-details">
                <div class="input-box">
                    <span class="details"> Full Name</span>
                    <input type="text" name="name" value="<?php echo $name ?>">
                </div>

                <div class="input-box">
                    <span class="details">Email</span>
                    <input type="text" name="email" value="<?php echo $email ?>">
                </div>

                <div class="input-box">
                    <span class="details">Mobile</span>
                    <input type="text" name="mobile" value="<?php echo $mobile ?>">
                </div>

                <div class="input-box">
                    <span class="details">Address</span>
                    <input type="text" name="address" value="<?php echo $address ?>">
                </div>

                <div class="input-box">
                    <span class="details">New Password</span>
                    <input type="password" name="newpw" placeholder="Enter new password" required>
                </div>

                <div class="input-box">
                    <span class="details"> Confirm Password</span>
                    <input type="password" name="confirmpw" placeholder="Confirm password" required>
                </div>
                </div>
        <div class="button">
            <input type="submit" name="submit" value="Update">
            </div>
        </form>
    </div>
    
</body>
</html>