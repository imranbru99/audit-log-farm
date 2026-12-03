<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogFarmRecord extends Model
{
    protected $table = 'b0534_record';

    protected $fillable = ['field_code', 'crop_name', 'field_note', 'reference_code', 'quantity_count', 'window_end'];

    protected $casts = ['window_end' => 'datetime'];
}
