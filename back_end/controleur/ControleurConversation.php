<?php

require_once __DIR__. "/../modele/objet/PDOConnect.php";
require_once __DIR__. "/../modele/objet/Conversation.php";
require_once __DIR__. "/../modele/dao/DaoConversation.php";
require_once __DIR__. "/../modele/objet/Message.php";
require_once __DIR__. "/../modele/dao/DaoMessage.php";


class ControleurConversation
{

    private DaoConversation $daoConversation;
    private PDOConnect $pdo;

    function __construct()
    {
        $this->pdo = new PDOConnect();
        $this->daoConversation = new DaoConversation($this->pdo->getConnection());
    }

    function findConversationByUsername($data): ?array
    {
        return $this->daoConversation->findByUsername($data["username"]);
    }

    /**
     * @throws Exception
     */
    function createConversation($data): int
    {
        $conversation = new Conversation(null, $data['user1'], $data['id_user1'], $data['user2'], $data['id_user2']);
        return $this->daoConversation->create($conversation);
    }

}