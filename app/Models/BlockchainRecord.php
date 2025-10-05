<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlockchainRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'certificate_id',
        'issuer_address',
        'earner_address',
        'tx_hash',
        'token_uri',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function certificate()
    {
        return $this->belongsTo(Certificate::class);
    }
}
