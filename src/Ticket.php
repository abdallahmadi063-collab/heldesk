<?php

class Ticket
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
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
        $this->title = $newTitle;    
    }

    public function changePriority(string $priority) : void
    {
        if (
        $priority === "Basse" ||
        $priority === "Moyenne" ||
        $priority === "Haute"
       )
       $this->priority = $priority;
    }

    public function close() : void
    {
        $this->status = "Fermé";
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

}