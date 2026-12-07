<?php

class Ticket
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    private const ALLOWED_PRIORITIES = ['basse', 'normale', 'haute', 'critique'];
    private const ALLOWED_STATUSES = ['ouvert', 'en_cours', 'ferme'];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->description = $description;

        // On réutilise les méthodes de contrôle dès la création
        $this->changeTitle($title);
        $this->changePriority($priority);
        $this->changeStatus($status);
    }

    // ---------- Lecture (getters) ----------

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    // ---------- Actions métier ----------

    public function display(): void
    {
        echo "--- Ticket #" . $this->id . " ---\n";
        echo "Titre       : " . $this->title . "\n";
        echo "Description : " . $this->description . "\n";
        echo "Priorité    : " . $this->priority . "\n";
        echo "État        : " . $this->status . "\n";
        echo "\n";
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException('Le titre ne peut pas etre vide.');
        }

        $this->title = $newTitle;
    }

    public function changePriority(string $newPriority): void
    {
        if (!in_array($newPriority, self::ALLOWED_PRIORITIES, true)) {
            throw new InvalidArgumentException('Priorite invalide.');
        }

        $this->priority = $newPriority;
    }

    public function changeStatus(string $newStatus): void
    {
        if (!in_array($newStatus, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException('Etat invalide.');
        }

        $this->status = $newStatus;
    }

    public function close(): void
    {
        $this->changeStatus('ferme');
    }
}