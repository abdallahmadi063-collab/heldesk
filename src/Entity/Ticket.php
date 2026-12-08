<?php

class Ticket
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private User $creator;
    private ?User $assignedTechnician = null;
    private array $comments = [];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        User $creator
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
        $this->creator = $creator;

    }

    public function getCreator(): User
    {
        return $this->creator;
    }

    public function assignTo(User $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?User
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }
    
    public function display() : void
    {
       echo "ID : " . $this->id . PHP_EOL;
       echo "Titre : " . $this->title . PHP_EOL;
       echo "Description : " . $this->description . PHP_EOL;
       echo "Priorité : " . $this->priority . PHP_EOL;
       echo "Statut : " . $this->status . PHP_EOL;

    }

    public function changeTitle(string $newTitle) : void
    {
        if (trim($newTitle) ==='') {
            throw new InvalidArgumentException(
                'Titre invalide'
            );
        }
        $this->title = $newTitle;    
    }

    public function changePriority(string $priority) : void
    {
       $allowedPriorities = [
           'Basse',
           'Normale',
           'Haute',
           'Critique'
        ];
        if (!in_array($priority, $allowedPriorities, true)) {
            throw new InvalidArgumentException(
                'Priorité invalide.'
            );
        }
        
       $this->priority = $priority;
    }

    public function changeStatus(string $status): void
    {
    $allowedStatus = [
        'Ouvert',
        'En_cours',
        'Ferme'
    ];

    if (!in_array($status, $allowedStatus, true)) {
        throw new InvalidArgumentException(
            'Statut invalide.'
        );
    }

    $this->status = $status;
    }

    public function close() : void
    {
        $this->status = "ferme";
    }

    public function getId(): int
    {
       return $this->id;
    }
      
    public function getTitle(): string
    {
       return $this->title;
    }
   
    public function getPriority(): string
    {
       return $this->priority;
    }

    public function getStatus(): string
    {
       return $this->status;
    }

    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }

    public function getComments(): array
    {
        return $this->comments;
    }

}