<?php

class Comment implements NotifiableInterface
{
    private int $id;
    private int $ticketId;
    private User $author;
    private string $content;

    public function __construct(int $id, int $ticketId, User $author, string $content)
    {
        if (trim($content) === '') {
            throw new InvalidArgumentException('Le commentaire ne peut pas etre vide.');
        }

        $this->id = $id;
        $this->ticketId = $ticketId;
        $this->author = $author;
        $this->content = $content;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTicketId(): int
    {
        return $this->ticketId;
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getContent(): string
    {
        return $this->content;
    }
        public function getNotificationMessage(): string
    {
        return 'Un nouveau commentaire a ete ajoute au ticket #' . $this->ticketId . '.';
    }
}