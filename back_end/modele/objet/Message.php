<?php
class Message implements JsonSerializable {

    private ?int $idMessage;
    private string $message;
    private int $idConversation;
    private string $auteur;
    private string $date;


    function __construct(?int $idMessage, int $idConversation, string $auteur, string $message, string $date) {
        $this->idMessage = $idMessage;
        $this->idConversation = $idConversation;
        $this->auteur = $auteur;
        $this->message = $message;
        $this->date = $date;
    }

    public function getIdMessage(): ?int {
        return $this->idMessage;
    }

    public function getMessage(): string {
        return $this->message;
    }

    public function getIdConversation(): int {
        return $this->idConversation;
    }

    public function getAuteur(): string {
        return $this->auteur;
    }

    public function getDate(): string {
        return $this->date;
    }

    public function jsonSerialize(): array
    {
        return [
            "idMessage" => $this->idMessage,
            "idConversation" => $this->idConversation,
            "auteur" => $this->auteur,
            "message" => $this->message,
            "date" => $this->date
        ];
    }
}