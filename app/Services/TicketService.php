<?php

namespace App\Services;

use App\Database\Database;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use InvalidArgumentException;
use PDO;
use RuntimeException;

class TicketService
{
    private const ALLOWED_PRIORITIES = ['low', 'normal', 'high', 'urgent'];
    private const ALLOWED_STATUSES = ['open', 'in_progress', 'waiting', 'closed'];
    private const MIN_DESCRIPTION_LENGTH = 10;

    public function __construct(
        private TicketRepository $repository,
        private ?PDO $pdo = null
    ) {
        $this->pdo = $this->pdo ?? Database::getConnection();
    }

    public function createTicket(Ticket $ticket): int
    {
        $title = trim($ticket->getTitle());
        $description = trim($ticket->getDescription());
        $priority = $ticket->getPriority();
        $userId = $ticket->getUserId();

        if ($title === '') {
            throw new InvalidArgumentException('Le titre est obligatoire.');
        }

        if (strlen($description) < self::MIN_DESCRIPTION_LENGTH) {
            throw new InvalidArgumentException('La description est trop courte.');
        }

        if (!in_array($priority, self::ALLOWED_PRIORITIES, true)) {
            throw new InvalidArgumentException('Priorité invalide.');
        }

        if ($userId <= 0) {
            throw new InvalidArgumentException("L'identifiant de l'auteur est invalide.");
        }

        $this->assertUserExists($userId);

        $ticketToSave = new Ticket(
            id: $ticket->getId(),
            title: $title,
            status: 'open',
            description: $description,
            priority: $priority,
            userId: $userId
        );

        return $this->repository->create($ticketToSave);
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function getTicketById(int $id): array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Identifiant de ticket invalide.');
        }

        $ticket = $this->repository->findById($id);
        if ($ticket === null) {
            throw new RuntimeException("Ticket #$id introuvable.");
        }

        return $ticket;
    }

    public function getTicketsByUser(int $userId): array
    {
        if ($userId <= 0) {
            throw new InvalidArgumentException('Identifiant utilisateur invalide.');
        }

        return $this->repository->findByUserId($userId);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $existing = $this->getTicketById($id);

        if (!in_array($status, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException('Statut invalide.');
        }

        $updated = new Ticket(
            id: (int) $existing['id'],
            title: (string) $existing['title'],
            status: $status,
            description: (string) $existing['description'],
            priority: (string) $existing['priority'],
            userId: (int) $existing['user_id']
        );

        return $this->repository->update($updated);
    }

    private function assertUserExists(int $userId): void
    {
        $stmt = $this->pdo->prepare('SELECT id FROM users WHERE id = :id');
        $stmt->execute(['id' => $userId]);

        if ($stmt->fetchColumn() === false) {
            throw new RuntimeException("L'utilisateur #$userId n'existe pas.");
        }
    }
}