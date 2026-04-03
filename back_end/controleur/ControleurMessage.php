<?php

require_once __DIR__. "/../modele/objet/PDOConnect.php";
require_once __DIR__. "/../modele/objet/Message.php";
require_once __DIR__. "/../modele/dao/DaoMessage.php";


class ControleurMessage
{

    private DaoMessage $daoMessage;
    private PDOConnect $pdo;

    function __construct()
    {
        $this->pdo = new PDOConnect();
        $this->daoMessage = new DaoMessage($this->pdo->getConnection());
    }

    function findMessageByIdConversation($idConversation): ?array
    {
        return $this->daoMessage->findByIdConversation($idConversation);
    }

    /**
     * @throws Exception
     */
    function createMessage($data): void
    {
        $dateISO = $data['date'];
        $dateObj = new DateTime($dateISO);
        $dateFormatted = $dateObj->format('Y-m-d H:i:s');
        
        $message = new Message(
            null, 
            (int)$data['idConversation'], 
            $data['auteur'], 
            $data['message'], 
            $dateFormatted
        );
        $this->daoMessage->create($message);
    }

}