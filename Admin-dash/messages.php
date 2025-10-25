<?php
session_start();
$admin_id = $_SESSION['admin'];
include "../database/database.class.php";
include "../Admin-dash/admin-dash.model.class.php";
include "../Admin-dash/admin-dash.controller.class.php";
$dash = new AdminDashContoller();
$msgs = $dash->getMsgs();
?>
<!DOCTYPE html>
<html lang="en" title="metermind">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Messages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/user-history.css">
</head>

<body>
    <main class="table">
        <section class="table__header">
            <h1>Messages</h1>
           

        </section>
        <section class="table__body">
        <table class="table">
  <thead>
    <tr>
  
      <th scope="col">MessageID</th>
      <th scope="col">MeterID</th>
      <th scope="col">UserID</th>
      <th scope="col">Name</th>
      <th scope="col">Message</th>
      <th scope="col">RecieptTime</th>
    </tr>
  </thead>
  <tbody>
    <?php
  if($msgs){
    while($row = array_shift($msgs)){
      $msg_id=$row['msg_id'];
      $meter_id=$row['meterid'];
      $user_id=$row['user_id'];
      $name=$row['name'];
      $mess=$row['msg'];
      $reciept_time=$row['reciept_time'];
      echo ' <tr>
      <th scope="row">'.$msg_id.'</th>
      <td>'.$meter_id.'</td>
      <td>'.$user_id.'</td> 
      <td>'.$name.'</td>
      <td>'.$mess.'</td>
      <td>'.$reciept_time.'</td> 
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




