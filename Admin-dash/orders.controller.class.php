<?php
class OrdersController extends admin{
    public function orders(){
        $results = $this ->viewOrders();
        return $results;
    }
}