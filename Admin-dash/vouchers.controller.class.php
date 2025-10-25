<?php
class vouchersController extends Vouchers{
public function vouchers(){
    $results = $this ->getVouchers();
    return $results;

}
}