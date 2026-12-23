<?php
declare(strict_types=1);

final class UserModel extends Model
{
    /**
     * Find an active user by username and return the active role details.
     * Column names match the existing training_center database.
     */
    public function findActiveForLogin(string $username): ?array
    {
        $sql = "
            SELECT
                u.user_id,
                u.role_id,
                u.username,
                u.email,
                u.password_hash,
                u.full_name,
                u.full_name_ar,
                u.mobile,
                u.avatar,
                u.preferred_language,
                u.is_active,
                r.role_code,
                r.role_name,
                r.role_name_ar
            FROM users AS u
            INNER JOIN roles AS r ON r.role_id = u.role_id
            WHERE u.username = :username
              AND u.is_active = 1
              AND r.is_active = 1
            LIMIT 1
        ";

        return $this->fetchOne($sql, ['username' => $username]);
    }

    public function updateLastLogin(int $userId): void
    {
        $this->execute(
            'UPDATE users SET last_login_at = NOW() WHERE user_id = :user_id',
            ['user_id' => $userId]
        );
    }
}
