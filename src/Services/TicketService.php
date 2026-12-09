<?php

namespace App\Services;

use App\Repositories\TicketRepositoryInterface;
use App\Entities\Ticket;


class TicketService
{
    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    public function createTicket(Ticket $ticket): Ticket
    {
        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);
        if ($ticket === null) {
            throw new \Exception('Ticket introuvable');
        }    
        return $ticket;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): void
    {
        $ticket = $this->getTicket($id);;

        if ($ticket->getStatus() === 'Ferme') {
            throw new \Exception('Le ticket est déjà fermé');
        }

        $ticket->close();
    } 

    public function deleteTicket(int $id): bool
    {
        return $this->repository->delete($id);
    }            

}