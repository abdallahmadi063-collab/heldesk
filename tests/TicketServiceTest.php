<?php

require_once __DIR__ . '/../app/Database/Database.php';
require_once __DIR__ . '/../app/Repositories/TicketRepository.php';
require_once __DIR__ . '/../app/Services/TicketService.php';

use App\Database\Database;
use App\Repositories\TicketRepository;
use App\Services\TicketService;

$pdo = Database::getConnection();

$repository = new TicketRepository();

$service = new TicketService($repository, $pdo);

echo "TicketService chargé avec succès." . PHP_EOL;