<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentCommission extends Model
{
    public const STATUS_ESTIMATED = 'estimated';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_PAID = 'paid';

    protected $fillable = [
        'registration_id', 'agent_id', 'amount', 'rule_type', 'rule_value', 'status',
        'approved_by', 'approved_at', 'paid_at', 'paid_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2', 'rule_value' => 'decimal:2',
        'approved_at' => 'datetime', 'paid_at' => 'datetime',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}
