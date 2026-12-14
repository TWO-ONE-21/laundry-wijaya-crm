<?php

namespace App\Models;

use CodeIgniter\Model;

class SalesTargetModel extends Model
{
    protected $table         = 'sales_targets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['period_year', 'period_month', 'target_amount', 'updated_by', 'updated_at'];

    public function getAllOrdered(): array
    {
        return $this->orderBy('period_year', 'DESC')
            ->orderBy('period_month', 'DESC')
            ->findAll();
    }

    public function getTargetMap(): array
    {
        $map = [];
        foreach ($this->findAll() as $row) {
            $ym       = sprintf('%04d-%02d', (int) $row['period_year'], (int) $row['period_month']);
            $map[$ym] = (int) $row['target_amount'];
        }
        return $map;
    }

    public function upsertTarget(int $year, int $month, int $amount, int $userId): bool
    {
        $existing = $this->where('period_year', $year)->where('period_month', $month)->first();
        $payload  = [
            'period_year'   => $year,
            'period_month'  => $month,
            'target_amount' => max(0, $amount),
            'updated_by'    => $userId,
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            return (bool) $this->update($existing['id'], $payload);
        }

        return (bool) $this->insert($payload);
    }
}
