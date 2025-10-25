<?php

class RechargeContr extends Recharge{
    private $meterid;
    public function __construct($meterid){
        $this->meterid;
    }
    public function topUp($meterid,$waterVoucher,$eleVoucher){
        /*if (empty($waterVoucher) && empty($eleVoucher)) {
            header("Location:recharge.php?error=insertvoucher");
            exit();
        } elseif (!empty($waterVoucher) && empty($eleVoucher)) {
            header("Location:recharge.php?waterrecharge=success");
            exit();
        } elseif (empty($waterVoucher) && !empty($eleVoucher)) {
            header("Location:recharge.php?elerecharge=success");
            exit();
        } */
        $this->recharge($meterid,$waterVoucher,$eleVoucher);
       
    }
}
