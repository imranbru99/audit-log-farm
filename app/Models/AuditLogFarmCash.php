<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogFarmCash extends Model
{
    protected $table = 'b0534_cash';

    protected $fillable = ['money_title', 'issued_on', 'net_amount', 'method_name', 'chase_on', 'receipt_sent'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
