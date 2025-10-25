<?php
error_reporting(E_ERROR | E_PARSE);
session_start();
$meterid = $_SESSION['meterid'];
//if(!isset($_GET['$meterid'])){
//$meterID = $_GET['meterid'];
include "../database/database.class.php";
include "../Customer-dash/customer_dash.model.class.php";
include "../Customer-dash/customer_dash.controller.class.php";
$balances = new CustomerDashController($meterid);
$values = new CustomerDashController($meterid);

$balance = $balances->MeterBal($meterid);
$value = $values->MeterPar($meterid);

$water = $balance[0]["bal_wat"];
$ele = $balance[0]["bal_ele"];

$volt = $value[0]["voltage"];
$curr = $value[0]["current"];
$pow = $value[0]["power"];



/*$values = new CustomerDashController($meterid);
$value = $values->MeterBal($meterid);
$water = $balance[0]["bal_wat"];
$ele = $balance[0]["bal_ele"];*/


// if water status and electricity status
$status_wat = $balance[0]['status_wat'];
if($water==0)
$status_wat=0;
if($ele==0)
$status_ele=0;
if($status_wat==1)
$status_wat="ON";
// else water status and electricity status

else
$status_wat="OFF";
$status_ele = $balance[0]['status_ele'];
if($status_ele==1)
$status_ele="ON";
else
$status_ele="OFF";
//$status_elec = $balance[0]['status_elec'];
$consumption = $balances->MeterCons($meterid);
if(empty($consumption[0]["wat_cons"]) && empty($consumption[0]["ele_cons"])){
    $water_cons=0;
    $ele_cons=0;

}
else{
$water_cons = $consumption[0]["wat_cons"];
$ele_cons = $consumption[0]["ele_cons"];
}
$visualize = array_reverse($balances->latest($meterid));
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer</title>
    <link rel="stylesheet" href="customer_dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.1/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script>
        setInterval(function(){
            location.reload();
        },60000);
    </script>

</head>
<body>
<div class="container">
    <div class="nav"> <!--Navigation starts-->
        <ul>
            <li >
                <a href="#">
                    <span class="icon"></span>
                    <span class="title">MeterMind Technologies</span>
                    
                </a>
            </li>

            
            <li>
                <a href="../Customer-dash/customer_dash.php">
                    <span class="icon"><ion-icon name="home-outline"></ion-icon></span>
                    <span class="title">Dashboard</span>
                </a>
            </li>

            
            <li>
                <a href="update-customer-info.php?meterid=<?php echo $meterid; ?>">
                    <span class="icon"><ion-icon name="information-circle-outline"></ion-icon></span>
                    <span class="title">Update Profile</span>
                </a>
            </li>

            
            <li>
                <a href="user-history.php">
                    <span class="icon"><ion-icon name="receipt-outline"></ion-icon></span>
                    <span class="title">History</span>
                </a>
            </li>

            <li>
                <a href="recharge.php">
                    <span class="icon"><ion-icon name="reload-outline"></ion-icon></span>
                    <span class="title">Recharge</span>
                </a>
            </li>


            
            <li>
                <a href="FAQs.php">
                    <span class="icon"><ion-icon name="help-circle-outline"></ion-icon></span>
                    <span class="title">FAQs</span>
                </a>
            </li>
            
            <li>
                <a href="questions.php">
                    <span class="icon"><ion-icon name="chatbubbles-outline"></ion-icon></span>
                    <span class="title">Questions</span>
                </a>
            </li>

            <li>
                <a href="../logout.inc.php">
                    <span class="icon"><ion-icon name="log-out-outline"></ion-icon></span>
                    <span class="title">LogOut</span>
                </a>
            </li>


        </ul>
    </div> <!--Navigation ends-->
    <!--Main section starts-->

    <div class="main">
        <div class="topbar">
            <div class="toggle">
                <ion-icon name="grid-outline"></ion-icon>
            </div>
            <h1>Customer</h1>

        </div>

        <div class="cardBox">
            <div class="card" id="watBtn">
                <div>
                    <div class="numbers"><?php echo "R".$water;?></div>
                    <div id="waterButton" class="cardName" >Water Bal. Status: <?php echo $status_wat ?></div>
                </div>

                <div class="iconBx">
                    <ion-icon name="water-outline"></ion-icon>
                </div>
            </div>

            <div class="card" id="eleBtn">
                <div>
                    <div class="numbers"><?php echo "R".$ele;?></div>
                    <div id="elecButton" class="cardName" >Electricity Bal. Status: <?php echo $status_ele ?></div>
                </div>

                <div class="iconBx">
                    <ion-icon name="flash-outline"></ion-icon>
                </div>
            </div>

            <div class="card">
                <div>
                    <div class="numbers" style="color:red;"><?php echo $water_cons. "L";?></div>
                    <div class="cardName">Water Consumption</div>
                </div>

                <div class="iconBx">
                <ion-icon name="color-fill-outline"></ion-icon>
                </div>
            </div>

            <div class="card">
                <div>
                    <div class="numbers" style="color:green;"><?php echo $ele_cons."kwh";?></div>
                    <div class="cardName">Electricity Consumption</div>
                </div>

                <div class="iconBx">
                <ion-icon name="trending-down-outline"></ion-icon>
                </div>
            </div>

            <!--div class="card">
                <div>
                    <div class="numbers" style="color:green;"><?php echo $volt."V";?></div>
                    <div class="cardName">Voltage</div>
                </div>

                <div class="iconBx">
                <ion-icon name="flash-outline"></ion-icon>
                </div>
            </div>-->
            <!--div class="card">
                <div>
                    <div class="numbers" style="color:green;"><?php echo $curr."A";?></div>
                    <div class="cardName">Current</div>
                </div>

                <div class="iconBx">
                <ion-icon name="flash-outline"></ion-icon>
                </div>
            </div>-->
            <!--div class="card">
                <div>
                    <div class="numbers" style="color:green;"><?php echo $pow."W";?></div>
                    <div class="cardName">Power</div>
                </div>

                <div class="iconBx">
                <ion-icon name="sunny-outline"></ion-icon>
                </div>
            </div>-->

        </div>
        <!---Electricity parameters-->
        <!--Electricity parameters end-->
        <!--cards ends-->
        <!--Order section starts-->
        <div class="details">
             <div class="recentOrders">
                <div class="cardHeader">
                        <h2>Analytics</h2>
                    <div class="chart">
                    
                    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
                    <script type="text/javascript">
                    google.charts.load('current', {'packages':['corechart']});
                    google.charts.setOnLoadCallback(drawChart);

                    function drawChart() {
                        var data = google.visualization.arrayToDataTable([
                        ['Date', 'water(L)', 'Electricity (KWh)'],
                        <?php foreach($visualize as $row){
                            echo "['" . $row['update_time']."',".$row['wat_cons'].",".$row['ele_cons']."],";
                        } ?>
                      
                        ]);

                        var options = {
                        backgroundColor: 'white',
                        title: 'Water and Electricity Usage',
                        titleTextStyle: {
                            fontSize: 25,
                            fontName: 'Source Sans Pro',
                            bold: true,
                            textAlign: 'center',
                            color: '#4F4F4F'
                        },
                        curveType: 'function',
                        legend: { position: 'bottom' },
                        vAxis:{title: 'Consumption',
                            titleTextStyle: {
                            fontSize: 25,
                            italic: false,
                            bold: true
                            },
                            viewWindow:{
                                min:0
                            }
                        }
                        };

                        var chart = new google.visualization.LineChart(document.getElementById('curve_chart'));

                        chart.draw(data, options);
                         }
                         </script>
                         <div id="curve_chart" style="width: 100vh; height: 600px; "></div>
                        </div>
                        </div>
                        </div> 

         <!--Recharge Section-->
             <!--<div class="recentCustomers">
                <div class="myTitle">
                    <h1>Want to top up your Accounts?</h1>
                    <h1> ...if yes, 😊</h1>
                    <h2>Click 👉<a href="recharge.php">Recharge</a>👈 now.</h2>
                </div>
            </div>-->
            </div>             
         </div>
    </div>

    <!--Main section ends-->

    <!--  Scripts  -->
    <!--<script src="recharge.js"></script>-->

    <script>
 
    
        $(document).ready(function(){
            $("#watBtn").click(function(e){
                e.preventDefault();
                var status = $("#waterButton").text();
            $("#waterButton").load("update-water-status.php", {
                status: status
            });
            });
        });
        $(document).ready(function(){
            $("#eleBtn").click(function(e){
                e.preventDefault();
                var status = $("#elecButton").text();
            $("#elecButton").load("update-ele-status.php", {
                status: status
            });
            });
        });
       
    </script>



</div>
<script>
    // menu toggle
    let toggle = document.querySelector(".toggle");
    let navigation = document.querySelector(".nav");
    let main = document.querySelector(".main");

    toggle.onclick = function(){
        navigation.classList.toggle("active");
        main.classList.toggle("active");
    }

  // add hovered class in seleted list item
    let list = document.querySelectorAll(".nav li");
    function activelink(){
        list.forEach((item) =>
        item.classList.remove("hovered"));
        item.classList.add("hovered");
    }
    list.forEach((item) =>
    item.addEventListener("mouseover", activelink));
</script>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>