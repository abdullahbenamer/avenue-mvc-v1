<?php
declare(strict_types=1);

class UserModel extends Model
{
    public function findByUsername(string $username): ?array
    {
        return $this->fetchOne(
            'SELECT user_id, user_name, full_name, user_role, user_password, avatar, is_active
             FROM users WHERE user_name = :username LIMIT 1',
            ['username' => $username]
        );
    }

    public function find(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT user_id, user_name, full_name, user_role, avatar, is_active, created_at
             FROM users WHERE user_id = :id LIMIT 1',
            ['id' => $id]
        );
    }

    public function all(): array
    {
        return $this->fetchAll(
            'SELECT user_id, user_name, full_name, user_role, avatar, is_active, created_at
             FROM users ORDER BY full_name, user_name'
        );
    }

    public function countAdministrators(): int
    {
        $row = $this->fetchOne(
            "SELECT COUNT(*) AS total FROM users WHERE user_role = 'ADMIN' AND is_active = 1"
        );
        return (int) ($row['total'] ?? 0);
    }

    public function create(array $data): int
    {
        $this->query(
            'INSERT INTO users (user_name, full_name, user_role, user_password, avatar, is_active)
             VALUES (:user_name, :full_name, :user_role, :user_password, :avatar, :is_active)',
            [
                'user_name' => $data['user_name'],
                'full_name' => $data['full_name'],
                'user_role' => $data['user_role'],
                'user_password' => password_hash($data['password'], PASSWORD_DEFAULT),
                'avatar' => $data['avatar'] ?? null,
                'is_active' => $data['is_active'],
            ]
        );

        return $this->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $sql = 'UPDATE users
                SET user_name = :user_name,
                    full_name = :full_name,
                    user_role = :user_role,
                    avatar = COALESCE(:avatar, avatar),
                    is_active = :is_active';

        $params = [
            'id' => $id,
            'user_name' => $data['user_name'],
            'full_name' => $data['full_name'],
            'user_role' => $data['user_role'],
            'avatar' => $data['avatar'] ?? null,
            'is_active' => $data['is_active'],
        ];

        if (!empty($data['password'])) {
            $sql .= ', user_password = :user_password';
            $params['user_password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $sql .= ' WHERE user_id = :id';
        $this->query($sql, $params);
    }

    /** Soft-delete: retain audit references in operational records. */
    public function deactivate(int $id): void
    {
        $this->query(
            'UPDATE users SET is_active = 0 WHERE user_id = :id',
            ['id' => $id]
        );
    }
}
