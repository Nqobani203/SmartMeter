<?php

class admin extends database{
    protected function logs(){
        $stmt = $this->connect()->prepare('SELECT* FROM records;');
        if (!$stmt->execute()){
            $stmt = NULL;
            exit();
        }
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $results;
        
    }
    protected function customers(){
        $stmt = $this->connect()->prepare('SELECT* FROM customers;');
        if (!$stmt->execute()){
            $stmt = NULL;
            exit();
        }
        $results = $stmt->rowCount();
        return $results;
        
    }
    protected function devices(){
        $stmt = $this->connect()->prepare('SELECT* FROM meters;');
        if (!$stmt->execute()){
            $stmt = NULL;
            exit();
        }
        $results = $stmt->rowCount();
        return $results;
        
    }
    protected function orders(){
        $stmt = $this->connect()->prepare('SELECT* FROM orders;');
        if (!$stmt->execute()){
            $stmt = NULL;
            exit();
        }else{
            $results = $stmt->rowCount();
            return $results;
        }
        
    }
    
    protected function messages(){
        $stmt = $this->connect()->prepare('SELECT* FROM messages;');
        if (!$stmt->execute()){
            $stmt = NULL;
            exit();
        }
        $results = $stmt->rowCount();
        return $results;
        
    }
    protected function getMess(){
        $stmt = $this->connect()->prepare('SELECT* FROM messages;');
        if (!$stmt->execute()){
            $stmt = NULL;
            exit();
        }
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $results;
        
    }
    protected function meters(){
        $stmt = $this->connect()->prepare('SELECT* FROM meters');
        if (!$stmt->execute()){
            $stmt = NULL;
            exit();
        }else{
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $results;
        }
        
    }
    protected function deleteMeter($id){
        $stmt = $this->connect()->prepare('DELETE FROM meters WHERE meterID = ?');
        if (!$stmt->execute(array($id))){
            $stmt = NULL;
            exit();
        }
        header("location:meters.php?delete=true");
        exit();
        
    }
    protected function addMeter(){
        $stmt = $this->connect()->prepare('INSERT INTO meters(ownerID, status_wat, status_ele, topup_wat, topup_ele, bal_wat, bal_ele)VALUES(NULL, 0, 0, 0, 0, 0, 0);');
        if (!$stmt->execute()){
            $stmt = NULL;
            exit();
        }else{
           header("location:meters.php?success");
        }
        
    }
    protected function fetchCustomers(){
        $stmt = $this->connect()->prepare('SELECT* FROM customers;');
        if (!$stmt->execute()){
            $stmt = NULL;
            exit();
        }else{
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $results;
        }
        
    }
    protected function deleteCustomer($id){
        $stmt = $this->connect()->prepare('DELETE FROM customers WHERE user_id=?;');
        if (!$stmt->execute(array($id))){
            $stmt = NULL;
            exit();
        }
        header("location:customers.php?delete=true");
        exit();
        
    }
    protected function newOrder($name, $mobile, $email, $address, $msg){
        $stmt = $this->connect()->prepare('INSERT INTO orders (name,email,mobile,address,message)VALUES(?,?,?,?,?);');
        if (!$stmt->execute(array($name, $email, $mobile, $address, $msg))){
            $stmt = NULL;
            exit();
        }else{
            header("location:order.php?order_success");
            exit();
        }
        
    }
    protected function viewOrders(){
        $stmt = $this->connect()->prepare('SELECT* FROM orders;');
        if(!$stmt->execute()){
            $stmt = NULL;
            exit();
        }
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return  $results;
}
    protected function getMeterData($meterid){
        $stmt = $this->connect()->prepare('SELECT* FROM meters WHERE meterID=?;');
        if (!$stmt->execute(array($meterid))){
            $stmt = NULL;
            exit();
        }
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt = NULL;
        $stmt = $this->connect()->prepare('UPDATE meters SET topup_wat = 0, topup_ele = 0 WHERE meterID = ?;');
        if (!$stmt->execute(array($meterid))){
                $stmt = NULL;
                exit();
        }
        return $results;
        
    }
    protected function updatecons($meterid, $wcons, $econs){
        $stmt = $this->connect()->prepare('INSERT INTO records(meterID,wat_cons,ele_cons)VALUES(?,?,?);');
        if (!$stmt->execute(array($meterid,$wcons,$econs))){
            $stmt = NULL;
            exit();
        }
        
    }
    protected function updateMet($meterid,$wstatus,$estatus,$wbal,$ebal,$evolt,$ecurr,$epow){
        $stmt = $this->connect()->prepare('UPDATE meters SET status_wat=?, status_ele=?, bal_wat=?, bal_ele=?, voltage=?, current=?, power=? WHERE meterID=?;');
        if (!$stmt->execute(array($wstatus,$estatus,$wbal,$ebal,$evolt,$ecurr,$epow,$meterid,))){
            $stmt = NULL;
            exit();
        }
        
    }
}