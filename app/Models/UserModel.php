<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table          = 'users';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'username',
        'name',
        'email',
        'phone',
        'address',
        'password_hash',
        'role',
        'loyalty_points',
    ];

    public function findByLogin(string $identity): ?array
    {
        $identity = trim($identity);
        if ($identity === '') {
            return null;
        }

        return $this->groupStart()
            ->where('username', $identity)
            ->orWhere('email', $identity)
            ->groupEnd()
            ->first();
    }

    public function getCustomers(): array
    {
        return $this->where('role', 'customer')
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    public function syncLoyaltyPoints(int $userId, int $points): bool
    {
        return (bool) $this->update($userId, ['loyalty_points' => max(0, $points)]);
    }
}
