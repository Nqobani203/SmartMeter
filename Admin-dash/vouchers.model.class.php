<?php

class Vouchers extends database{
    protected function getVouchers(){
        $stmt = $this->connect()->prepare('SELECT* FROM vouchers;');
        if (!$stmt->execute()){
            $stmt = NULL;
            exit();
        }else{
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $results;
        }
        
    }
}
