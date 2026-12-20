<?php

class Review
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(
        int $requestId,
        int $userId,
        string $text
    ): bool {

        $stmt = $this->pdo->prepare(
            "INSERT INTO reviews
            (request_id, user_id, review_text)
            VALUES (?, ?, ?)"
        );

        return $stmt->execute([
            $requestId,
            $userId,
            $text
        ]);
    }
}