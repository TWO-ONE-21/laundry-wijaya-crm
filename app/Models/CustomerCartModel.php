<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerCartModel extends Model
{
    protected $table         = 'customer_carts';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'user_id',
        'cart_json',
        'item_count',
        'subtotal',
        'updated_at',
    ];

    public function ensureTable(): void
    {
        if ($this->db->tableExists($this->table)) {
            return;
        }

        $this->db->query("CREATE TABLE IF NOT EXISTS `customer_carts` (
            `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
            `user_id` INT(11) UNSIGNED NOT NULL,
            `cart_json` LONGTEXT NOT NULL,
            `item_count` INT(11) UNSIGNED NOT NULL DEFAULT 0,
            `subtotal` INT(11) UNSIGNED NOT NULL DEFAULT 0,
            `updated_at` DATETIME NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_cart_user` (`user_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    }

    public function syncUserCart(int $userId, array $cart): void
    {
        if ($userId <= 0) {
            return;
        }
        $this->ensureTable();

        if (empty($cart)) {
            $this->where('user_id', $userId)->delete();
            return;
        }

        $count    = 0;
        $subtotal = 0;
        $items    = [];
        foreach ($cart as $item) {
            $qty      = (float) ($item['qty'] ?? 0);
            $price    = (int) ($item['price'] ?? 0);
            $count   += 1;
            $subtotal += (int) round($qty * $price);
            $items[]  = $item;
        }

        $payload = [
            'user_id'    => $userId,
            'cart_json'  => json_encode($items, JSON_UNESCAPED_UNICODE),
            'item_count' => $count,
            'subtotal'   => $subtotal,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $existing = $this->where('user_id', $userId)->first();
        if ($existing) {
            $this->update((int) $existing['id'], $payload);
        } else {
            $this->insert($payload);
        }
    }

    public function clearUserCart(int $userId): void
    {
        if ($userId <= 0) {
            return;
        }
        $this->ensureTable();
        $this->where('user_id', $userId)->delete();
    }

    public function countActiveCarts(): int
    {
        $this->ensureTable();
        return (int) $this->where('item_count >', 0)->countAllResults();
    }

    public function getActiveCartsWithCustomers(): array
    {
        $this->ensureTable();
        $rows = $this->db->table('customer_carts c')
            ->select('c.*, u.username, u.name, u.phone, u.email, u.address')
            ->join('users u', 'u.id = c.user_id', 'inner')
            ->where('c.item_count >', 0)
            ->orderBy('c.updated_at', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($rows as &$row) {
            $decoded      = json_decode((string) ($row['cart_json'] ?? '[]'), true);
            $row['items'] = is_array($decoded) ? $decoded : [];
        }

        return $rows;
    }
}
