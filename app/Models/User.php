<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'wallet_address',
        'role',
        'organization_id',
    ];


    // User pripada organizaciji
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    // User može da podnese više zahteva
    public function requests()
    {
        return $this->hasMany(Request::class);
    }

    // User može da ima više blockchain zapisa
    public function blockchainRecords()
    {
        return $this->hasMany(BlockchainRecord::class);
    }
}
