<?php
error_reporting(E_ERROR | E_PARSE);
class question extends database{
    protected function sendMsg($meterid, $userid, $name, $message){
        $stmt = $this->connect()->prepare('INSERT INTO messages (meterid,user_id,name,msg) VALUES (?,?,?,?);');
        if(!$stmt->execute(array($meterid, $userid, $name, $message))){
            header("location:questions.php?failed");
            $stmt = NULL;
            exit();
        }
        $stmt=NULL;
        header("location:questions.php?sent");
        exit();
    }
}

