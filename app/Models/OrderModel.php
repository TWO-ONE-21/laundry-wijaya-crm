<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'invoice_code',
        'user_id',
        'customer_name',
        'promotion_id',
        'order_channel',
        'fulfillment_type',
        'courier_service',
        'shipping_cost',
        'shipping_address',
        'estimated_ready_at',
        'tracking_note',
        'payment_method',
        'payment_status',
        'transfer_bank',
        'payment_proof',
        'subtotal',
        'discount_amount',
        'total_amount',
        'status',
        'paid_at',
        'received_at',
    ];

    public const STATUS_META = [
        'pending'          => ['label' => 'Menunggu Konfirmasi', 'badge' => 'warning'],
        'washing'          => ['label' => 'Sedang Dicuci',       'badge' => 'info'],
        'drying'           => ['label' => 'Sedang Dikeringkan',  'badge' => 'info'],
        'ironing'          => ['label' => 'Sedang Disetrika',    'badge' => 'primary'],
        'ready_for_pickup' => ['label' => 'Siap Diambil',        'badge' => 'mint'],
        'delivering'       => ['label' => 'Sedang Diantar',      'badge' => 'primary'],
        'completed'        => ['label' => 'Selesai Diterima',    'badge' => 'success'],
        'cancelled'        => ['label' => 'Dibatalkan',          'badge' => 'danger'],
    ];

    public function generateInvoiceCode(): string
    {
        $prefix = 'LWJ-' . date('Ymd') . '-';
        $last   = $this->select('invoice_code')
            ->like('invoice_code', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        $nextNum = 1;
        if ($last && preg_match('/(\d{4})$/', $last['invoice_code'], $m)) {
            $nextNum = ((int) $m[1]) + 1;
        }

        return $prefix . sprintf('%04d', $nextNum);
    }

    public function getOrdersWithDetails(array $filters = []): array
    {
        $builder = $this->db->table('orders o')
            ->select('o.*, u.username AS member_username, u.phone AS member_phone, p.code AS promo_code')
            ->join('users u', 'u.id = o.user_id', 'left')
            ->join('promotions p', 'p.id = o.promotion_id', 'left');

        if (! empty($filters['status']) && $filters['status'] !== 'all') {
            $builder->where('o.status', $filters['status']);
        }
        if (! empty($filters['channel']) && $filters['channel'] !== 'all') {
            $builder->where('o.order_channel', $filters['channel']);
        }
        if (! empty($filters['payment']) && $filters['payment'] !== 'all') {
            if ($filters['payment'] === 'proof_pending') {
                $builder->where('o.payment_status', 'unpaid')
                    ->whereIn('o.payment_method', ['transfer', 'qris'])
                    ->where('o.payment_proof IS NOT NULL', null, false)
                    ->where('o.payment_proof !=', '');
            } else {
                $builder->where('o.payment_method', $filters['payment']);
            }
        }
        if (! empty($filters['search'])) {
            $kw = trim((string) $filters['search']);
            $builder->groupStart()
                ->like('o.invoice_code', $kw)
                ->orLike('o.customer_name', $kw)
                ->orLike('u.username', $kw)
                ->groupEnd();
        }

        $orders = $builder->orderBy('o.created_at', 'DESC')
            ->orderBy('o.id', 'DESC')
            ->get()
            ->getResultArray();

        return $this->attachItemsToOrders($orders);
    }

    public function countPendingPaymentProofs(): int
    {
        return $this->where('payment_status', 'unpaid')
            ->whereIn('payment_method', ['transfer', 'qris'])
            ->where('status !=', 'cancelled')
            ->where('payment_proof IS NOT NULL', null, false)
            ->where('payment_proof !=', '')
            ->countAllResults();
    }

    public function getOrderDetail(int $orderId): ?array
    {
        $order = $this->db->table('orders o')
            ->select('o.*, u.username AS member_username, u.phone AS member_phone, u.email AS member_email, p.code AS promo_code, p.title AS promo_title')
            ->join('users u', 'u.id = o.user_id', 'left')
            ->join('promotions p', 'p.id = o.promotion_id', 'left')
            ->where('o.id', $orderId)
            ->get()
            ->getRowArray();

        if (! $order) {
            return null;
        }

        $order['items'] = $this->db->table('order_items oi')
            ->select('oi.*, s.name AS service_name, s.category AS service_category, s.image_path, s.estimated_duration')
            ->join('services s', 's.id = oi.service_id', 'left')
            ->where('oi.order_id', $orderId)
            ->get()
            ->getResultArray();

        return $order;
    }

    public function getCustomerOrders(int $userId): array
    {
        $orders = $this->db->table('orders o')
            ->select('o.*, p.code AS promo_code')
            ->join('promotions p', 'p.id = o.promotion_id', 'left')
            ->where('o.user_id', $userId)
            ->orderBy('o.created_at', 'DESC')
            ->orderBy('o.id', 'DESC')
            ->get()
            ->getResultArray();

        return $this->attachItemsToOrders($orders);
    }

    private function attachItemsToOrders(array $orders): array
    {
        if (empty($orders)) {
            return [];
        }

        $orderIds = array_column($orders, 'id');
        $items    = $this->db->table('order_items oi')
            ->select('oi.*, s.name AS service_name')
            ->join('services s', 's.id = oi.service_id', 'left')
            ->whereIn('oi.order_id', $orderIds)
            ->get()
            ->getResultArray();

        $itemMap = [];
        foreach ($items as $it) {
            $itemMap[(int) $it['order_id']][] = $it;
        }

        foreach ($orders as &$ord) {
            $ord['items'] = $itemMap[(int) $ord['id']] ?? [];
        }

        return $orders;
    }

    public function getSalesReport(string $startDate, string $endDate): array
    {
        $start = $startDate . ' 00:00:00';
        $end   = $endDate . ' 23:59:59';

        $rows = $this->db->table('orders o')
            ->select('o.*, p.code AS promo_code')
            ->join('promotions p', 'p.id = o.promotion_id', 'left')
            ->where('o.status', 'completed')
            ->where('o.created_at >=', $start)
            ->where('o.created_at <=', $end)
            ->orderBy('o.created_at', 'DESC')
            ->get()
            ->getResultArray();

        $summary = [
            'total_orders'    => count($rows),
            'gross_subtotal'  => 0,
            'total_discount'  => 0,
            'total_shipping'  => 0,
            'net_revenue'     => 0,
            'online_revenue'  => 0,
            'walk_in_revenue' => 0,
        ];

        foreach ($rows as $r) {
            $summary['gross_subtotal'] += (int) $r['subtotal'];
            $summary['total_discount'] += (int) $r['discount_amount'];
            $summary['total_shipping'] += (int) $r['shipping_cost'];
            $summary['net_revenue']    += (int) $r['total_amount'];
            if ($r['order_channel'] === 'online') {
                $summary['online_revenue'] += (int) $r['total_amount'];
            } else {
                $summary['walk_in_revenue'] += (int) $r['total_amount'];
            }
        }

        return [
            'rows'    => $rows,
            'summary' => $summary,
        ];
    }
}
