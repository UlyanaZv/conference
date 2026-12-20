<?php

class Request
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(
        int $userId,
        int $roomId,
        string $date,
        string $payment
    ): bool {

        $stmt = $this->pdo->prepare(
            "INSERT INTO requests
            (user_id, room_id, start_date, payment_method)
            VALUES (?, ?, ?, ?)"
        );

        return $stmt->execute([
            $userId,
            $roomId,
            $date,
            $payment
        ]);
    }

    public function getByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
        "SELECT requests.*, rooms.name AS room_name,
                reviews.id AS review_id
         FROM requests
         JOIN rooms ON requests.room_id = rooms.id
         LEFT JOIN reviews ON requests.id = reviews.request_id
         WHERE requests.user_id = ?
         ORDER BY requests.created_at DESC"
    );

    $stmt->execute([$userId]);

    return $stmt->fetchAll();
    }
}