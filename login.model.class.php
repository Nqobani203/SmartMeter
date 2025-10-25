<?php
class Login extends database{
    protected function getUser($meterID, $password){
        $stmt = $this->connect()->prepare('SELECT ownerID FROM meters WHERE meterID=?;');
        if(!$stmt->execute(array($meterID))){
            $stmt = NULL;
            header("Location:login.php?couldn'tfindowner");
            exit();
        }
        if($stmt->rowCount()==0){
            $stmt = NULL;
            header("Location:login.php?error=nodevice");
            exit();
        }
        $owner = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $ownerID = $owner[0]["ownerID"];
        $stmt = $this->connect()->prepare('SELECT pass FROM customers WHERE user_id =?;');

        if(!$stmt->execute(array($ownerID))){
            $stmt = NULL;
            header("Location:login.php?getuserStmtFailed");
            exit();
        }
        if($stmt->rowCount()==0){
            $stmt = NULL;
            header("Location:login.php?error=usernotfound");
            exit();
        }
        $pwdHashed = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $checkpwd = password_verify($password, $pwdHashed[0]["pass"]);

        if($checkpwd ==false){
            $stmt = NULL;
            header("Location:../login.php?error=wrongpassword");
            exit();
        }
        else if($checkpwd ==true){
            $stmt = $this->connect()->prepare('SELECT* FROM customers WHERE user_id=? AND pass=?;');
            if(!$stmt->execute(array($ownerID, $pwdHashed[0]["pass"]))){
                $stmt = NULL;
                header("Location:login.php?failed");
                exit();
            }
            if($stmt->rowCount()==0){
                $stmt = NULL;
                header("Location:login.php?nouser");
                exit();
            }
            $user = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $stmt = NULL;
            header("Location:Customer-dash/customer_dash.php");
            exit();
        }
        $stmt = NULL;
    }
}