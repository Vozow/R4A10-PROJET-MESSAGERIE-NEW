<?php

require_once __DIR__. "/../modele/objet/PDOConnect.php";
require_once __DIR__. "/../modele/dao/DaoUtilisateur.php";
require_once __DIR__. "/../modele/objet/Utilisateur.php";

class ControleurUtilisateur
{

    private DaoUtilisateur $daoUtilisateur;
    private PDOConnect $pdo;

    function __construct()
    {
        $this->pdo = new PDOConnect();
        $this->daoUtilisateur = new DaoUtilisateur($this->pdo->getConnection());
    }

    //Retourne l'utilisateur via ses infos de connexion
    function findUser($username): ?Utilisateur
    {
        return $this->daoUtilisateur->findUser($username);
    }

    function findAllUsers(): array
    {
        return $this->daoUtilisateur->findAllUsers();
    }
    
    function addUser($user): bool
    {
        try {
            $this->daoUtilisateur->insertUser($user);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    function findUserByUsername($username): ?Utilisateur
    {
        return $this->daoUtilisateur->findUserByUsername($username);
    }
}
