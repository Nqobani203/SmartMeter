<?php

class AdminDashContoller extends admin{
    public function getLogs(){
        $results = $this ->logs();
        return $results;
    }
    public function getCustomers(){
        $results = $this ->customers();
        return $results;

    }
    public function getDevices(){
        $results = $this ->devices();
        return $results;

    }
    public function getOrders(){
        $results = $this ->orders();
        return $results;

    }
    public function getMessages(){
        $results = $this ->messages();
        return $results;

    }
    public function viewOrders(){
        $results = $this ->viewOrders();
        return $results;

    }
    public function getMsgs(){
        $results = $this ->getMess();
        return $results;

    }
    public function getMeters(){
        $results = $this ->meters();
        return $results;

    }
    public function deleteDevice($id){
        $results = $this ->deleteMeter($id);
    }
    public function addDevice(){
        $results = $this ->addMeter();
    }
    public function viewCustomers(){
        $results = $this ->fetchCustomers();
        return $results;
    }
    public function deleteuser($id){
        $this ->deleteCustomer($id);
    }
    public function placeorder($name, $mobile, $email, $address, $msg) {
        $this->newOrder($name, $mobile, $email, $address, $msg);
    }

}