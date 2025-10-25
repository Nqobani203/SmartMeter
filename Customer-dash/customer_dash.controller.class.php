<?php
error_reporting(E_ERROR | E_PARSE);
session_start();
class CustomerDashController extends CustomerDash{
    private $meterid;
    public function __construct($meterid){
        $this->meterid;
    }
    public function MeterBal($meterid){
       return $results = $this->getMeterBal($meterid);
       /*$water = $results[0]["bal_wat"];
      header("location:test.php?water2=" . $water);
      exit();*/
    }


    public function MeterPar($meterid){
        return $results = $this->getMeterPar($meterid);
        /*$water = $results[0]["bal_wat"];
       header("location:test.php?water2=" . $water);
       exit();*/
     }



    public function MeterCons($meterid){
        return $results = $this->getMeterCons($meterid);
    }

    public function setOFFWater($meterid){
        $this->disableWaterMeter($meterid);
    }
    public function setOFFEle($meterid){
        $this->disableEleMeter($meterid);
    }
    
    public function setONWater($meterid){
        $this->enableWaterMeter($meterid);
    }
    public function setONEle($meterid){
        $this->enableEleMeter($meterid);
    }
    public function latest($meterid){
        $results = $this->getLatestData($meterid);
        return $results;
    }

    /*public function topUp($meterid,$eleVoucher,$waterVoucher){
        $this->recharge($meterid,$eleVoucher,$waterVoucher);
       
    }*/

}