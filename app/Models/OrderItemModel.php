<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table         = 'order_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'order_id',
        'service_id',
        'quantity',
        'unit_label',
        'unit_price',
        'item_subtotal',
        'fragrance_option',
        'extra_treatment',
        'notes',
    ];
}
