<?php

    class DaoConversation {

        private PDO $pdo;

        public function __construct(PDO $pdo){
            $this->pdo = $pdo;
        }

        public function create($donnee): int{
            if (!$donnee instanceof Conversation) { throw new InvalidArgumentException(); }
            $sql = "INSERT INTO CONVERSATION (User1, IdUser1, User2, IdUser2) VALUES (:User1, :IdUser1, :User2, :IdUser2)";
            $req = $this->pdo->prepare($sql);
            $req->execute([
                ':User1' => $donnee->getUser1(),
                ':IdUser1' => $donnee->getIdUser1(),
                ':User2' => $donnee->getUser2(),
                ':IdUser2' => $donnee->getIdUser2()
            ]);
            return (int)$this->pdo->lastInsertId();
        }

        public function findByUsername(string $username): ?array{
            $req = $this->pdo->prepare("SELECT * FROM CONVERSATION WHERE User1 = :Username OR User2 = :Username");
            $req->execute([':Username' => $username]);
            $lignes = $req->fetchAll(PDO::FETCH_ASSOC);
            if (empty($lignes)) { 
                return null;
            }
            else{
                $conversations = [];
                foreach ($lignes as $ligne) {
                    $conversations[] = new Conversation(
                        $ligne['IdConversation'],
                        $ligne['User1'],
                        $ligne['IdUser1'],
                        $ligne['User2'],
                        $ligne['IdUser2']
                    );
                }
                return $conversations;
            }
        }
        
    }
