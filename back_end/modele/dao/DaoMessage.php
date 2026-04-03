<?php

    class DaoMessage {

        private PDO $pdo;

        public function __construct(PDO $pdo){
            $this->pdo = $pdo;
        }

        public function create($donnee): void{
            if (!$donnee instanceof Message) { throw new InvalidArgumentException(); }
            $sql = "INSERT INTO MESSAGE (IdConversation, Auteur, Message, Date) VALUES (:IdConversation, :Auteur, :Message, :Date)";
            $req = $this->pdo->prepare($sql);
            $req->execute([
                ':IdConversation' => $donnee->getIdConversation(),
                ':Auteur' => $donnee->getAuteur(),
                ':Message' => $donnee->getMessage(),
                ':Date' => $donnee->getDate()
            ]);
        }

        public function findByIdConversation(string $id): array{
            $req = $this->pdo->prepare("SELECT * FROM MESSAGE WHERE IdConversation = :IdConversation ORDER BY Date ASC");
            $req->execute([':IdConversation' => $id]);
            $lignes = $req->fetchAll(PDO::FETCH_ASSOC);
            $messages = [];
            foreach ($lignes as $ligne) {
                $messages[] = new Message(
                    $ligne['IdMessage'],
                    $ligne['IdConversation'],
                    $ligne['Auteur'],
                    $ligne['Message'],
                    $ligne['Date']
                );
            }
            return $messages;
        }
    }
