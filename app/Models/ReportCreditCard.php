<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportCreditCard extends Model
{
    protected $fillable = [
        'subscription_report_id',
        'bank',
        'currency',
        'line',
        'used'
    ];

    protected $casts = [
        'line' => 'decimal:2',
        'used' => 'decimal:2'
    ];

    public function subscriptionReport()
    {
        return $this->belongsTo(SubscriptionReport::class);
    }
}
