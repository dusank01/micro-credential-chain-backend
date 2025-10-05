<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'organization_id',
        'issued_at',
        'learning_outcomes',
        'prerequisites',
        'duration',
        'token_uri'
    ];

    // Sertifikat pripada organizaciji
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    // Sertifikat može biti tražen u više zahteva
    public function requests()
    {
        return $this->hasMany(Request::class);
    }

    // Sertifikat može imati više blockchain zapisa
    public function blockchainRecords()
    {
        return $this->hasMany(BlockchainRecord::class);
    }
}
