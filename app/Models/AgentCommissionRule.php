<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentCommissionRule extends Model
{
    protected $fillable = ['package_id', 'type', 'value', 'is_active', 'updated_by'];

    protected $casts = ['value' => 'decimal:2', 'is_active' => 'boolean'];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
