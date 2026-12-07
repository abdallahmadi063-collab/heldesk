<?php

class Ticket
{
    public int $id;
    public string $title;
    public string $description;
    public string $priority;
    public string $status;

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
       echo "ID : " . $this->id . "<br>";
       echo "Titre : " . $this->title . "<br>";
       echo "Description : " . $this->description . "<br>";
       echo "Priorité : " . $this->priority . "<br>";
       echo "Statut : " . $this->status . "<br>";

    }

    public function changeTitle(string $newTitle) : void
    {
        $this->title = $newTitle;    
    }

    public function changePriority(string $priority) : void
    {
       $this->priority = $priority;
    }

    public function close() : void
    {
        $this->status = "Fermé";
    }
}