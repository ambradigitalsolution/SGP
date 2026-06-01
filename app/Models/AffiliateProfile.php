<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AffiliateProfile extends Model
{
    protected $fillable = [
        'user_id',
        'affiliate_code',
        'phone',
        'address',
        'bank_name',
        'account_number',
        'total_commission',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
