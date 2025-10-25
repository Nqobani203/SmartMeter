<?php

class Update extends database{
    protected function userInfo($meterID){

        $stmt = $this->connect()->prepare('SELECT ownerID FROM meters WHERE meterID=?');
        if(!$stmt->execute(array($meterID))){
            $stmt = NULL;
            exit();
        }
        $ID = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $ownerID = $ID[0]["ownerID"];
        $stmt = $this->connect()->prepare('SELECT * FROM customers WHERE user_id = ?;');
        if(!$stmt->execute(array($ownerID))){
            $stmt = NULL;
            exit();
        }
       return  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        //$stmt=NULL;
       // $name = $results[0]["name"];
        //header("location:test.php?".$name);
        //exit();
    }
    protected function updateUser($name, $email, $address, $password, $mobile, $userid){
        $stmt = $this->connect()->prepare('UPDATE customers SET name = ?, email= ?, address= ?, mobile= ?, pass=? WHERE user_id = ?;');
        $hashedpwd = password_hash($password, PASSWORD_DEFAULT);
        if(!$stmt->execute(array($name,$email,$address,$mobile,$hashedpwd,$userid))){
            $stmt = NULL;
            exit();
        }
        $stmt=NULL;
        header("location:../Customer-dash/customer_dash.php?update=success");
        exit();
    }
}


