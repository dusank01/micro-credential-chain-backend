<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    use HasFactory;

    /**
     * Polja koja se mogu masovno popuniti (fillable).
     */
    protected $fillable = [
        'user_id',
        'certificate_id',
        'status',
        'token_uri',
        'blockchain_tx_hash',
        'blockchain_request_id',
    ];

    /**
     * Relacija: zahtev pripada korisniku (studentu).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relacija: zahtev pripada sertifikatu.
     */
    public function certificate()
    {
        return $this->belongsTo(Certificate::class);
    }
}
