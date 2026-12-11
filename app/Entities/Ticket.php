<?php

namespace App\Entities;

class Ticket
{
    public function __construct(
        private int $id,
        private string $title,
        private string $status = 'open',
        private string $description = '',
        private string $priority = 'normal',
        private int $userId = 0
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

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function close(): void
    {
        $this->status = 'closed';
    }
}