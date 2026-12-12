<?php

namespace EveBuyback\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class BuybackSubmission extends Model
{
    protected $table = 'buyback_submissions';

    protected $fillable = [
        'user_id', 'location', 'raw_items', 'items', 'janice_payload',
        'market_total', 'offer_total', 'percentage', 'status',
        'contract_reference', 'admin_note', 'processed_by', 'processed_at',
    ];

    protected $casts = [
        'items' => 'array',
        'janice_payload' => 'array',
        'market_total' => 'decimal:2',
        'offer_total' => 'decimal:2',
        'percentage' => 'decimal:2',
        'processed_at' => 'datetime',
    ];
}
