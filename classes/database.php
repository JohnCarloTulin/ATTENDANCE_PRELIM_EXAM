<?php
class Database {
    protected $conn;
    public function __construct() {
        $this->conn = new PDO("mysql:host=localhost;dbname=attendance_system","root","");
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    protected function query($sql,$params=[]){
        $stmt=$this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
