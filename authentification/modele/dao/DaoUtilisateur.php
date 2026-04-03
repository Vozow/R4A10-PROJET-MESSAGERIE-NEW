<?php

class DaoUtilisateur
{

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findUser($email): ?Utilisateur
    {
        $sql = "SELECT * FROM USER WHERE email = :email";
        $req = $this->pdo->prepare($sql);
        $req->execute([
            ':email' => $email
        ]);
        $ligne = $req->fetch(PDO::FETCH_ASSOC);
        if ($ligne === false) {
            return null;
        }
        else{
            return new Utilisateur($ligne['id'], $ligne['email'], $ligne['username'], $ligne['password']);
        }
    }

    public function findAllUsers(): array
    {
        $sql = "SELECT * FROM USER";
        $req = $this->pdo->prepare($sql);
        $req->execute();
        $users = [];
        while ($ligne = $req->fetch(PDO::FETCH_ASSOC)) {
            $users[] = new Utilisateur($ligne['id'], $ligne['email'], $ligne['username'], null);
        }
        return $users;
    }

    public function insertUser(Utilisateur $user): void
    {
        $sql = "INSERT INTO USER (email, username, password) VALUES (:email, :username, :password)";
        $req = $this->pdo->prepare($sql);
        $req->execute([
            ':email' => $user->getEmail(),
            ':username' => $user->getUsername(),
            ':password' => password_hash($user->getPassword(), PASSWORD_DEFAULT)
        ]);
    }
    public function findUserByUsername($username): ?Utilisateur
    {
        $sql = "SELECT * FROM USER WHERE username = :username";
        $req = $this->pdo->prepare($sql);
        $req->execute([
            ':username' => $username
        ]);
        $ligne = $req->fetch(PDO::FETCH_ASSOC);
        if ($ligne === false) {
            return null;
        }
        else{
            return new Utilisateur($ligne['id'], $ligne['email'], $ligne['username'], $ligne['password']);
        }
    }}


