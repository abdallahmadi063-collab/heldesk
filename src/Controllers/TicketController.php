<?php

namespace App\Controllers;

use App\Services\TicketService;
use App\Entities\Ticket;

class TicketController
{
    public function __construct(
        private TicketService $ticketService
    ) {
    }

    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }

    public function show(int $id): ?Ticket
    {
        return $this->ticketService->getTicket($id);
    }

    public function create(Ticket $ticket): Ticket
    {
        return $this->ticketService->createTicket($ticket);
    }

    public function close(int $id): void
    {
        $this->ticketService->closeTicket($id);
    }
}