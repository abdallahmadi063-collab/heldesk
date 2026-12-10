<?php

interface NotifiableInterface
{
    public function notify(string $message): void;
}