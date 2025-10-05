<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'country',
        'city',
        'contact',
    ];

    // Jedna organizacija ima više korisnika
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Jedna organizacija izdaje više sertifikata
    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
}
