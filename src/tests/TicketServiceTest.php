<?php 

require_once __DIR__ . '/../Repositories/TicketRepositoryInterface.php';
require_once __DIR__ . '/../Repositories/InMemoryTicketRepository.php';
require_once __DIR__ . '/../Services/TicketService.php';

use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$repository = new InMemoryTicketRepository();

$ticketService = new TicketService($repository);

echo "Service créé avec succès";
