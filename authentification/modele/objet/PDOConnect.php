<?php

class PDOConnect{
    private string $servername;
    private string $username;
    private string $password;
    private string $dbname;

    public function __construct(){
        $this->servername = "mysql-messagerieiut3auth.alwaysdata.net";
        $this->username = "messagerieiut3auth_user";
        $this->password = "m1M9Q9}mbrQz+{n";
        $this->dbname = "messagerieiut3auth_database";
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
