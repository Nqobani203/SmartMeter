<?php

class History extends database{
    protected function getHistory($meterid){
        $stmt = $this->connect()->prepare('SELECT* FROM records WHERE meterID = ?;');
        if(!$stmt->execute(array($meterid))){
            $stmt = NULL;
            exit();
        }
        else{
            $results =$stmt->fetchAll(PDO::FETCH_ASSOC);
            return $results;
        }
    }
}