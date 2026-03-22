<?php

class Connection{
    protected $conn;
    private $configFile = __DIR__ . "/conf.json";

    public function __construct()
    {
        $this->makeConnection();
    }

    private function makeConnection()
    {
        $configData = file_get_contents($this->configFile); 
        // $configData={"host":"db","userName":"root","password":"test","db":"dbname"}

        $c = json_decode($configData, true); 
        // $c=['host'=>'db','userName'=>'root',...]

        $dsn = "mysql:host=" . $c['host'] . ";dbname=" . $c['db'];
        $this->conn = new PDO($dsn, $c['userName'], $c['password']);
    }

    public function getConn()
    {
        return $this->conn;
    }

    public function __destruct()
    {
        $this->conn = null;
    }
}