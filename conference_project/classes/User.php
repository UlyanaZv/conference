<?php

class User
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByLogin(string $login): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM users WHERE login = ?"
        );

        $stmt->execute([$login]);

        return $stmt->fetch();
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, login, full_name, phone, email, role
             FROM users WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }
}