<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $guarded = [];

    public function affiliate()
    {
        return $this->belongsTo(User::class, 'affiliate_user_id');
    }
}
