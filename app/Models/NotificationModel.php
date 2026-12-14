<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table         = 'notifications';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'user_id',
        'recipient_role',
        'title',
        'message',
        'link_url',
        'type',
        'is_read',
        'created_at',
    ];

    public function ensureTable(): void
    {
        if ($this->db->tableExists($this->table)) {
            return;
        }

        $this->db->query("CREATE TABLE IF NOT EXISTS `notifications` (
            `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
            `user_id` INT(11) UNSIGNED NULL,
            `recipient_role` VARCHAR(20) NOT NULL DEFAULT 'admin',
            `title` VARCHAR(140) NOT NULL,
            `message` VARCHAR(255) NOT NULL,
            `link_url` VARCHAR(255) NOT NULL DEFAULT '',
            `type` VARCHAR(20) NOT NULL DEFAULT 'info',
            `is_read` TINYINT(1) NOT NULL DEFAULT 0,
            `created_at` DATETIME NULL,
            PRIMARY KEY (`id`),
            KEY `idx_notif_lookup` (`recipient_role`, `user_id`, `is_read`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    }

    public function pushForRole(string $role, string $title, string $message, string $linkUrl = '', string $type = 'info'): int
    {
        $this->ensureTable();
        $this->insert([
            'user_id'        => null,
            'recipient_role' => $role,
            'title'          => mb_substr($title, 0, 140),
            'message'        => mb_substr($message, 0, 255),
            'link_url'       => mb_substr($linkUrl, 0, 255),
            'type'           => $type,
            'is_read'        => 0,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->getInsertID();
    }

    public function pushForUser(int $userId, string $title, string $message, string $linkUrl = '', string $type = 'info', string $role = 'customer'): int
    {
        $this->ensureTable();
        $this->insert([
            'user_id'        => $userId,
            'recipient_role' => $role,
            'title'          => mb_substr($title, 0, 140),
            'message'        => mb_substr($message, 0, 255),
            'link_url'       => mb_substr($linkUrl, 0, 255),
            'type'           => $type,
            'is_read'        => 0,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->getInsertID();
    }

    private function applyRecipientFilter($builder, int $userId, string $role)
    {
        if (in_array($role, ['admin', 'owner', 'cs'], true)) {
            $builder->where('recipient_role', $role)
                ->groupStart()
                    ->where('user_id', null)
                    ->orWhere('user_id', $userId)
                ->groupEnd();
        } else {
            $builder->where('user_id', $userId);
        }

        return $builder;
    }

    public function getForUser(int $userId, string $role, int $limit = 15): array
    {
        $this->ensureTable();
        $builder = $this->db->table($this->table);
        $this->applyRecipientFilter($builder, $userId, $role);

        return $builder->orderBy('id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function countUnread(int $userId, string $role): int
    {
        $this->ensureTable();
        $builder = $this->db->table($this->table)->where('is_read', 0);
        $this->applyRecipientFilter($builder, $userId, $role);

        return (int) $builder->countAllResults();
    }

    public function markRead(int $id, int $userId, string $role): bool
    {
        $this->ensureTable();
        $builder = $this->db->table($this->table)->where('id', $id);
        $this->applyRecipientFilter($builder, $userId, $role);

        return (bool) $builder->update(['is_read' => 1]);
    }

    public function markAllRead(int $userId, string $role): bool
    {
        $this->ensureTable();
        $builder = $this->db->table($this->table)->where('is_read', 0);
        $this->applyRecipientFilter($builder, $userId, $role);

        return (bool) $builder->update(['is_read' => 1]);
    }
}
