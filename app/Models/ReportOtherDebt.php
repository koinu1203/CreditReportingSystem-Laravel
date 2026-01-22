<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportOtherDebt extends Model
{
    protected $fillable = [
        'subscription_report_id',
        'entity',
        'currency',
        'amount',
        'expiration_days'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expiration_days' => 'integer'
    ];

    public function subscriptionReport()
    {
        return $this->belongsTo(SubscriptionReport::class);
    }
}
