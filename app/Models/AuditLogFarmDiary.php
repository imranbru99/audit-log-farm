<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogFarmDiary extends Model
{
    protected $table = 'b0534_diary';

    protected $fillable = ['entry_title', 'happened_at', 'attachment_ref', 'cost_impact', 'public_flag', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
