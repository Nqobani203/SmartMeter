<?php

//database connection
class database{
    protected function connect(){
        try{
            $username = "root";
            $password = "";
            $dbh = new PDO("mysql:host=localhost;dbname=metermind",$username, $password);
            return $dbh;
        }
        catch (PDOException $e){
            print "error!!:".$e->getMessage()."<br />";
            die();
        }
    }
}
