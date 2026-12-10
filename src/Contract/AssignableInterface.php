<?php

interface AssignableInterface
{
    public function assignTo(User $technician): void;

    public function unassign(): void;
}