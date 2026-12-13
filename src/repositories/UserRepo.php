<?php
// Datenbankzugriffe für Benutzerkonten und Profildaten.

declare(strict_types=1);

class UserRepo
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByEmail(string $email): ?array
    {
        $sql = 'SELECT * FROM users WHERE email = :email LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'email' => $email,
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT id, name, email, role, address, telephone, profile_bio, card_last4, card_expiry, created_at
                FROM users
                WHERE id = :id
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO users
                (name, email, password_hash, role, address, telephone, profile_bio, card_last4, card_expiry)
                VALUES
                (:name, :email, :password_hash, :role, :address, :telephone, :profile_bio, :card_last4, :card_expiry)';

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'name'          => $data['name'],
            'email'         => $data['email'],
            'password_hash' => $data['password_hash'],
            'role'          => $data['role'] ?? 'investor',
            'address'       => $data['address'] ?? null,
            'telephone'     => $data['telephone'] ?? null,
            'profile_bio'   => $data['profile_bio'] ?? null,
            'card_last4'    => $data['card_last4'] ?? null,
            'card_expiry'   => $data['card_expiry'] ?? null,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updatePersonalDetails(int $id, array $data): bool
    {
        $sql = 'UPDATE users
                SET name = :name,
                    address = :address,
                    telephone = :telephone,
                    profile_bio = :profile_bio,
                    card_last4 = :card_last4,
                    card_expiry = :card_expiry
                WHERE id = :id';

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id'          => $id,
            'name'        => $data['name'],
            'address'     => $data['address'] !== '' ? $data['address'] : null,
            'telephone'   => $data['telephone'] !== '' ? $data['telephone'] : null,
            'profile_bio' => $data['profile_bio'] !== '' ? $data['profile_bio'] : null,
            'card_last4'  => $data['card_last4'] !== '' ? $data['card_last4'] : null,
            'card_expiry' => $data['card_expiry'] !== '' ? $data['card_expiry'] : null,
        ]);
    }
}