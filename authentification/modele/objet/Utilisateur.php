<?php

class Utilisateur implements JsonSerializable{

    private ?int $id;
    private string $email;
    private string $username;
    private ?string $password;

    public function __construct(?int $id, string $email, string $username, ?string $password)
    {
        $this->id = $id;
        $this->email = $email;
        $this->username = $username;
        $this->password = $password;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getusername(): string
    {
        return $this->username;
    }

    public function getPassword() : ?string
    {
        return $this->password;
    }

    public function jsonSerialize() : array
    {
        return [
            "id" => $this->id,
            "email" => $this->email,
            "username" => $this->username,
        ];
    }
}