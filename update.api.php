<?php
// Get name and salary data from server
$meterid = $_POST['meterid'];
$ebal = $_POST['ebal'];
$wbal = $_POST['wbal'];
$estatus = $_POST['estatus'];
$wstatus = $_POST['wstatus'];
$econs = $_POST['econs'];
$wcons = $_POST['wcons'];
$evolt = $_POST['evoltage'];
$ecurr = $_POST['ecurrent'];
$epow = $_POST['epower'];

include "database/database.class.php";
include "Admin-dash/admin-dash.model.class.php";
include "Admin-dash/admin-dash.controller.class.php";
//the following code is responsible for fetching data from the databasE
class PutData extends admin{
    public function UpdateConsumption($meterid, $wcons, $econs){
       $this->updateCons($meterid, $wcons, $econs);
    }
    public function UpdateMeters($meterid,$wstatus, $estatus, $wbal, $ebal, $evolt, $ecurr, $epow){
        $this->updateMet($meterid,$wstatus, $estatus, $wbal, $ebal, $evolt, $ecurr, $epow);
     }
}
$updateObj = new PutData;
$updateObj->UpdateConsumption($meterid, $wcons, $econs);
$updateObj->UpdateMeters($meterid,$wstatus, $estatus, $wbal, $ebal, $evolt, $ecurr, $epow);