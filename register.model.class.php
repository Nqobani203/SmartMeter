<?php
class Register extends database{
    protected function checkOwner($meterID){
        $stmt = $this->connect()->prepare('SELECT ownerID FROM meters WHERE meterID=?;');
        if(!$stmt->execute(array($meterID))){
            $stmt = NULL;
            exit();
        }
        $results =false;
        if($stmt->rowCount()==0){
            return true;
        }
        else $results = false;
        return $results;
    }
    //checking the meter devices
    protected function checkMeter($meterID){
        $stmt = $this->connect()->prepare('SELECT meterID FROM meters WHERE meterID =?;');
        if(!$stmt->execute(array($meterID))){
            $stmt = NULL;
            exit();
        }
        $results = false;
        if($stmt->rowCount() > 0){
            $results = true;
        }
        else $results = false;
        return $results;
    }
    //$this->setUser($this->name, $this->meterID, $this->email,  $this->address, $this->password, $this->mobile);
       
    protected function setUser($name, $email, $meterID, $address, $password,$mobile){
        $stmt = $this->connect()->prepare('INSERT INTO customers (name,email,address,pass,mobile) VALUES (?,?,?,?,?);');
        $hashedpwd = password_hash($password, PASSWORD_DEFAULT);

        if(!$stmt->execute(array($name, $email, $address, $hashedpwd,$mobile))){
            $stmt = NULL;
            exit();
        }
        $stmt=NULL;

        $stmt = $this->connect()->prepare('SELECT * FROM customers WHERE email = ?;');
        if(!$stmt->execute(array($email))){
            $stmt = NULL;
            exit();
        }
        if($stmt->rowCount()==0){
            $stmt = NULL;
            header("Location:../../php/login.php?ownernotfound");
            exit();
        }
    
        $ID = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $ownerID = $ID[0]["user_id"];

        $stmt = $this->connect()->prepare('UPDATE meters SET ownerID = ? WHERE meterID = ?;');
        if(!$stmt->execute(array($ownerID, $meterID))){
            $stmt = NULL;
            exit();
        }
        if($stmt->rowCount()==0){
            $stmt = NULL;
            ?>
        <div id="liveAlertPlaceholder"></div>
        <button type="button" class="btn btn-primary" id="liveAlertBtn">Account Created Successfully</button>
       <?php
            header("Location:login.php?cantfindthedevice");
            exit();
        }
        
        header("Location:login.php?success");
        
    }


}
