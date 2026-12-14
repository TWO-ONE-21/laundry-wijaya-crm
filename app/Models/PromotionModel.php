<?php

namespace App\Models;

use CodeIgniter\Model;

class PromotionModel extends Model
{
    protected $table         = 'promotions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'code',
        'title',
        'description',
        'discount_type',
        'discount_value',
        'min_purchase',
        'target_segment',
        'start_date',
        'end_date',
        'is_active',
    ];

    public const SEGMENT_LABELS = [
        'all'        => 'Semua Pelanggan',
        'non_member' => 'Pelanggan Baru / Tamu Outlet',
        'champions'  => 'Champions',
        'loyal'      => 'Loyal Customers',
        'potential'  => 'Potential Loyalist',
        'at_risk'    => 'At Risk',
        'lost'       => 'Lost / Hibernating',
    ];

    public function getActivePromos(?string $today = null): array
    {
        $today = $today ?? date('Y-m-d');
        return $this->where('is_active', 1)
            ->where('start_date <=', $today)
            ->where('end_date >=', $today)
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    public function getEligiblePromosForSegment(string $segment, ?string $today = null, bool $isNonMemberEligible = false): array
    {
        $today = $today ?? date('Y-m-d');
        return $this->where('is_active', 1)
            ->where('start_date <=', $today)
            ->where('end_date >=', $today)
            ->groupStart()
                ->where('target_segment', 'all')
                ->orWhere('target_segment', $segment)
                ->when($isNonMemberEligible || $segment === 'non_member', static function ($q) {
                    $q->orWhere('target_segment', 'non_member');
                })
            ->groupEnd()
            ->orderBy('discount_value', 'DESC')
            ->findAll();
    }

    public static function isCustomerEligibleForSegment(string $targetSegment, string $customerSegment, bool $isNonMemberEligible = false): bool
    {
        if ($targetSegment === 'all') {
            return true;
        }
        if ($targetSegment === 'non_member') {
            return $isNonMemberEligible || $customerSegment === 'non_member' || $customerSegment === 'new';
        }
        return $targetSegment === $customerSegment;
    }

    public function validatePromoForCustomer(
        string $code,
        int $subtotal,
        string $customerSegment,
        ?string $today = null,
        bool $isNonMemberEligible = false
    ): array {
        $code  = strtoupper(trim($code));
        $today = $today ?? date('Y-m-d');

        if ($code === '') {
            return ['valid' => false, 'message' => 'Kode promo kosong.', 'discount' => 0, 'promotion' => null];
        }

        $promo = $this->where('code', $code)->first();
        if (! $promo) {
            return ['valid' => false, 'message' => 'Kode promo tidak ditemukan.', 'discount' => 0, 'promotion' => null];
        }
        if ((int) $promo['is_active'] !== 1) {
            return ['valid' => false, 'message' => 'Kode promo sedang dinonaktifkan.', 'discount' => 0, 'promotion' => null];
        }
        if ($today < $promo['start_date'] || $today > $promo['end_date']) {
            return ['valid' => false, 'message' => 'Kode promo berada di luar periode aktif.', 'discount' => 0, 'promotion' => null];
        }
        if (! self::isCustomerEligibleForSegment((string) $promo['target_segment'], $customerSegment, $isNonMemberEligible)) {
            $label = self::SEGMENT_LABELS[$promo['target_segment']] ?? $promo['target_segment'];
            return [
                'valid'     => false,
                'message'   => "Kode promo {$promo['code']} khusus untuk segmen {$label}.",
                'discount'  => 0,
                'promotion' => null,
            ];
        }
        if ($subtotal < (int) $promo['min_purchase']) {
            return [
                'valid'     => false,
                'message'   => 'Minimal transaksi Rp ' . number_format((int) $promo['min_purchase'], 0, ',', '.') . ' untuk memakai promo ini.',
                'discount'  => 0,
                'promotion' => null,
            ];
        }

        $discount = self::calculateDiscount($promo, $subtotal);
        return [
            'valid'     => true,
            'message'   => 'Promo ' . $promo['code'] . ' berhasil diterapkan (-Rp ' . number_format($discount, 0, ',', '.') . ').',
            'discount'  => $discount,
            'promotion' => $promo,
        ];
    }

    public static function calculateDiscount(array $promo, int $subtotal): int
    {
        if ($promo['discount_type'] === 'percent') {
            $disc = (int) round($subtotal * ((int) $promo['discount_value'] / 100));
            return min($subtotal, max(0, $disc));
        }

        return min($subtotal, max(0, (int) $promo['discount_value']));
    }

    public function getPromoUsageStats(): array
    {
        return $this->db->table('promotions p')
            ->select("p.*, COUNT(o.id) AS used_count, COALESCE(SUM(o.discount_amount), 0) AS total_discount_given")
            ->join('orders o', "o.promotion_id = p.id AND o.status != 'cancelled'", 'left')
            ->groupBy('p.id')
            ->orderBy('p.id', 'ASC')
            ->get()
            ->getResultArray();
    }
}
