<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogFarmSupply extends Model
{
    protected $table = 'b0534_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'next_delivery', 'contract_until', 'supply_note', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
