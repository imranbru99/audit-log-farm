<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogFarmParty extends Model
{
    protected $table = 'b0534_party';

    protected $fillable = ['account_name', 'contact_name', 'account_note', 'owner_name', 'channel_name', 'approved_flag'];

    protected $casts = ['approved_flag' => 'boolean'];
}
