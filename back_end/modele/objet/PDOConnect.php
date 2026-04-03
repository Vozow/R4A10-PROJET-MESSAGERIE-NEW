<?php

class PDOConnect{
    private string $servername;
    private string $username;
    private string $password;
    private string $dbname;

    public function __construct(){
        $this->servername = "mysql-messagerieiut3backend.alwaysdata.net";
        $this->username = "messagerieiut3backend";
        $this->password = "m1M9Q9}mbrQz+{n";
        $this->dbname = "messagerieiut3backend_bd";
    }

    public function getConnection(): PDO{
        try{
            $connect = new PDO("mysql:host=$this->servername;dbname=$this->dbname", $this->username, $this->password);
            $connect -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $connect;
        } catch (PDOException $e){
            die("Erreur de connexion :". $e->getMessage());
        }
    }
}
