<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderRatingModel extends Model
{
    protected $table         = 'order_ratings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'order_id',
        'user_id',
        'rating',
        'review_text',
        'admin_reply',
        'replied_by',
        'replied_role',
        'replied_at',
        'created_at',
    ];

    public function ensureTable(): void
    {
        if ($this->db->tableExists($this->table)) {
            return;
        }

        $this->db->query("CREATE TABLE IF NOT EXISTS `order_ratings` (
            `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
            `order_id` INT(11) UNSIGNED NOT NULL,
            `user_id` INT(11) UNSIGNED NOT NULL,
            `rating` TINYINT(1) UNSIGNED NOT NULL,
            `review_text` TEXT NULL,
            `admin_reply` TEXT NULL,
            `replied_by` INT(11) UNSIGNED NULL,
            `replied_role` VARCHAR(20) NULL,
            `replied_at` DATETIME NULL,
            `created_at` DATETIME NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_rating_order` (`order_id`),
            KEY `idx_rating_user` (`user_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    }

    public function findByOrderId(int $orderId): ?array
    {
        $this->ensureTable();
        $row = $this->db->table('order_ratings r')
            ->select('r.*, u.name AS customer_name, u.username, rep.name AS replier_name')
            ->join('users u', 'u.id = r.user_id', 'left')
            ->join('users rep', 'rep.id = r.replied_by', 'left')
            ->where('r.order_id', $orderId)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function getStoreSummary(): array
    {
        $this->ensureTable();
        $row = $this->db->table($this->table)
            ->select('COUNT(id) AS total_reviews, COALESCE(AVG(rating), 0) AS avg_rating, SUM(CASE WHEN admin_reply IS NULL OR admin_reply = "" THEN 1 ELSE 0 END) AS unreplied_count')
            ->get()
            ->getRowArray();

        $distRows = $this->db->table($this->table)
            ->select('rating, COUNT(id) AS cnt')
            ->groupBy('rating')
            ->get()
            ->getResultArray();

        $dist = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($distRows as $dr) {
            $star = (int) $dr['rating'];
            if (isset($dist[$star])) {
                $dist[$star] = (int) $dr['cnt'];
            }
        }

        return [
            'total_reviews'   => (int) ($row['total_reviews'] ?? 0),
            'avg_rating'      => round((float) ($row['avg_rating'] ?? 0), 1),
            'unreplied_count' => (int) ($row['unreplied_count'] ?? 0),
            'distribution'    => $dist,
        ];
    }

    public function getServiceRatingStats(): array
    {
        $this->ensureTable();
        $rows = $this->db->table('order_items oi')
            ->select('oi.service_id, COUNT(DISTINCT r.id) AS total_reviews, COALESCE(AVG(r.rating), 0) AS avg_rating')
            ->join('order_ratings r', 'r.order_id = oi.order_id', 'inner')
            ->groupBy('oi.service_id')
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['service_id']] = [
                'avg'   => round((float) $row['avg_rating'], 1),
                'count' => (int) $row['total_reviews'],
            ];
        }

        return $map;
    }

    public function getRecentReviews(int $limit = 8): array
    {
        return $this->getReviewsList(null, false, $limit);
    }

    public function getReviewsList(?int $starFilter = null, bool $onlyUnreplied = false, int $limit = 100): array
    {
        $this->ensureTable();
        $builder = $this->db->table('order_ratings r')
            ->select('r.*, u.name AS customer_name, u.username, o.invoice_code, o.total_amount, o.created_at AS order_created_at, rep.name AS replier_name')
            ->join('users u', 'u.id = r.user_id', 'left')
            ->join('orders o', 'o.id = r.order_id', 'left')
            ->join('users rep', 'rep.id = r.replied_by', 'left');

        if ($starFilter !== null && $starFilter >= 1 && $starFilter <= 5) {
            $builder->where('r.rating', $starFilter);
        }
        if ($onlyUnreplied) {
            $builder->groupStart()
                ->where('r.admin_reply IS NULL', null, false)
                ->orWhere('r.admin_reply', '')
                ->groupEnd();
        }

        $rows = $builder->orderBy('r.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();

        if (! empty($rows)) {
            $orderIds = array_values(array_unique(array_filter(array_column($rows, 'order_id'))));
            if (! empty($orderIds)) {
                $items = $this->db->table('order_items oi')
                    ->select('oi.order_id, s.name AS service_name')
                    ->join('services s', 's.id = oi.service_id', 'left')
                    ->whereIn('oi.order_id', $orderIds)
                    ->get()
                    ->getResultArray();

                $srvMap = [];
                foreach ($items as $it) {
                    if (! empty($it['service_name'])) {
                        $srvMap[(int) $it['order_id']][] = $it['service_name'];
                    }
                }
                foreach ($rows as &$row) {
                    $row['services'] = array_values(array_unique($srvMap[(int) $row['order_id']] ?? []));
                }
            }
        }

        return $rows;
    }

    public function submitReplyWithNotification(int $ratingId, int $staffId, string $staffRole, string $replyText): array
    {
        $this->ensureTable();
        $replyText = trim($replyText);
        if ($replyText === '') {
            return ['ok' => false, 'message' => 'Teks balasan tidak boleh kosong.'];
        }

        $rating = $this->find($ratingId);
        if (! $rating) {
            return ['ok' => false, 'message' => 'Data ulasan tidak ditemukan.'];
        }

        $this->update($ratingId, [
            'admin_reply'  => $replyText,
            'replied_by'   => $staffId,
            'replied_role' => $staffRole,
            'replied_at'   => date('Y-m-d H:i:s'),
        ]);

        if (! empty($rating['user_id'])) {
            $order = (new OrderModel())->find((int) $rating['order_id']);
            $inv   = $order['invoice_code'] ?? ('#' . $rating['order_id']);
            $label = $staffRole === 'owner' ? 'Owner Laundry Wijaya' : 'Admin Laundry Wijaya';
            (new NotificationModel())->pushForUser(
                (int) $rating['user_id'],
                'Balasan Ulasan ' . $inv,
                $label . ' membalas ulasan Anda: "' . mb_substr($replyText, 0, 100) . '"',
                'user/pesanan/' . $rating['order_id'],
                'info'
            );
        }

        return ['ok' => true, 'message' => 'Balasan ulasan berhasil disimpan dan dikirim ke pelanggan.'];
    }
}
