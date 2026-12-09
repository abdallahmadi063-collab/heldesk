<?php

namespace App\Entities;

class Ticket
{
    public function __construct(
        private int $id,
        private string $title,
        private string $status
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function close(): void
    {
    $this->status = "Ferme";
    }
}