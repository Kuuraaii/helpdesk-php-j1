<?php

class Ticket implements NotifiableInterface
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private User $creator;
    private ?Technician $assignedTechnician = null;
    private array $comments = [];

    private const ALLOWED_PRIORITIES = ['basse', 'normale', 'haute', 'critique'];
    private const ALLOWED_STATUSES = ['ouvert', 'en_cours', 'ferme'];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        User $creator
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->creator = $creator;

        $this->changeTitle($title);
        $this->changePriority($priority);
        $this->changeStatus($status);
    }

    // ---------- Lecture ----------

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

    public function getCreator(): User
    {
        return $this->creator;
    }

    // ---------- Affectation ----------

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    // ---------- Commentaires ----------

    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }

    public function getComments(): array
    {
        return $this->comments;
    }

    // ---------- Actions métier ----------

    public function display(): void
    {
        echo "--- Ticket #" . $this->id . " ---\n";
        echo "Titre       : " . $this->title . "\n";
        echo "Description : " . $this->description . "\n";
        echo "Priorité    : " . $this->priority . "\n";
        echo "État        : " . $this->status . "\n";
        echo "Créateur    : " . $this->creator->getName() . "\n";

        if ($this->assignedTechnician === null) {
            echo "Technicien  : non affecté\n";
        } else {
            echo "Technicien  : " . $this->assignedTechnician->getName() . "\n";
        }

        echo "Commentaires (" . count($this->comments) . ") :\n";
        foreach ($this->comments as $comment) {
            echo "  - " . $comment->getAuthor()->getName() . " : " . $comment->getContent() . "\n";
        }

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
        public function getNotificationMessage(): string
    {
        return 'Le ticket #' . $this->id . ' "' . $this->title . '" est actuellement ' . $this->status . '.';
    }
}