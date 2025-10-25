<?php
include "database/database.class.php";
include "Admin-dash/admin-dash.model.class.php";
//include "Admin-dash/admin-dash.controller.class.php";
//the following code is responsible for fetching data from the database
$meterid = 007;
class GetData extends admin{
    private $meterid;
    public function __construct($meter){
        $this->meterid = $meter;
    }
    public function getData($meterid){
       $results = $this->getMeterData($meterid);
       return $results;
    }
}
$obj = new GetData($meterid);
$balances = $obj->getData($meterid);
$response = json_encode($balances);
header('content-type: application/jason');
echo $response;
