<?php

abstract class User
{
    private int $id;
    private string $name;
    private string $email;

    public function __construct(int $id, string $name, string $email)
    {
        $this->id = $id;
        $this->name = $name;
        $this->changeEmail($email);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->name . ' (' . $this->getRole() . ')';
    }

    public function changeEmail(string $newEmail): void
    {
        if (filter_var($newEmail, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }

        $this->email = $newEmail;
    }

    abstract public function getRole(): string;
}