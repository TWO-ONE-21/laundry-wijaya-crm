<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table         = 'services';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name',
        'category',
        'unit_label',
        'min_qty',
        'estimated_duration',
        'description',
        'price',
        'daily_quota',
        'image_path',
        'allow_fragrance_choice',
        'is_available',
    ];

    public const CATEGORY_LABELS = [
        'kiloan'      => 'Cuci Kiloan',
        'express'     => 'Express & Kilat 6 Jam',
        'satuan'      => 'Cuci Satuan',
        'paket_hemat' => 'Paket Hemat',
    ];

    public const FRAGRANCE_OPTIONS = [
        'Reverie Night Lady',
        'Reverie Stronger',
        'Superzet Magic-Acha',
        'Tanpa Parfum',
    ];

    public const TREATMENT_OPTIONS = [
        'Standar Liquid Deterjen',
        'Alkalite Anti Noda',
    ];

    public function getCatalog(?string $category = null, ?string $keyword = null, bool $onlyAvailable = true): array
    {
        $builder = $this->builder();
        if ($onlyAvailable) {
            $builder->where('is_available', 1);
        }
        if ($category !== null && $category !== '' && $category !== 'all') {
            $builder->where('category', $category);
        }
        if ($keyword !== null && trim($keyword) !== '') {
            $kw = trim($keyword);
            $builder->groupStart()
                ->like('name', $kw)
                ->orLike('description', $kw)
                ->groupEnd();
        }

        return $builder->orderBy('FIELD(category, "kiloan", "express", "paket_hemat", "satuan")', '', false)
            ->orderBy('price', 'ASC')
            ->get()
            ->getResultArray();
    }
}
