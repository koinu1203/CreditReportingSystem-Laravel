<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionReport extends Model
{
    protected $fillable = [
        'subscription_id',
        'period'
    ];

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function creditCards()
    {
        return $this->hasMany(ReportCreditCard::class);
    }

    public function otherDebts()
    {
        return $this->hasMany(ReportOtherDebt::class);
    }

    public function loans()
    {
        return $this->hasMany(ReportLoan::class);
    }
}
