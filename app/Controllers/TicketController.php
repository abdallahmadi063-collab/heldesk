<?php

namespace App\Controllers;

use App\Entities\Ticket;
use App\Services\TicketService;
use InvalidArgumentException;
use Throwable;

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

    public function create(array $input, int $userId): array
    {
        try {
            $ticket = new Ticket(
                id: 0,
                title: (string) ($input['title'] ?? ''),
                status: 'open',
                description: (string) ($input['description'] ?? ''),
                priority: (string) ($input['priority'] ?? 'normal'),
                userId: $userId
            );

            $ticketId = $this->ticketService->createTicket($ticket);

            return [
                'success' => true,
                'id' => $ticketId,
                'message' => 'Ticket créé avec succès.',
            ];
        } catch (InvalidArgumentException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        } catch (Throwable $e) {
            error_log($e->getMessage());

            return [
                'success' => false,
                'error' => 'Impossible de créer le ticket pour le moment.',
            ];
        }
    }

    public function changeStatus(int $ticketId, string $status): array
    {
        try {
            $updated = $this->ticketService->updateStatus($ticketId, $status);

            return [
                'success' => $updated,
                'message' => $updated ? 'Statut mis à jour.' : 'Aucune modification effectuée.',
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}