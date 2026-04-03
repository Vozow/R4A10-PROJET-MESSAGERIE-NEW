<?php
class Conversation implements JsonSerializable {

    private ?int $idConversation;
    private string $user1;
    private string $idUser1;
    private string $user2;
    private string $idUser2;

    function __construct(?int $idConversation, string $user1, string $idUser1, string $user2, string $idUser2) {
        $this->idConversation = $idConversation;
        $this->user1 = $user1;
        $this->idUser1 = $idUser1;
        $this->user2 = $user2;
        $this->idUser2 = $idUser2;
    }

    public function getIdConversation(): ?int {
        return $this->idConversation;
    }

    public function getUser1(): string {
        return $this->user1;
    }

    public function getIdUser1(): string {
        return $this->idUser1;
    }

    public function getUser2(): string {
        return $this->user2;
    }

    public function getIdUser2(): string {
        return $this->idUser2;
    }

    public function jsonSerialize(): array
    {
        return [
            "idConversation" => $this->idConversation,
            "user1" => $this->user1,
            "idUser1" => $this->idUser1,
            "user2" => $this->user2,
            "idUser2" => $this->idUser2
        ];
    }
}