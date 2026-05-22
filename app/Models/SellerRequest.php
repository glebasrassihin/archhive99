<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerRequest extends Model
{
    protected $fillable = [
        'user_id', 'full_name', 'phone', 'passport_number',
        'instagram', 'telegram', 'experience', 'reason',
        'status', 'admin_comment'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}