<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pokreće kreiranje tabele 'requests'.
     */
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();

            // 🔗 Strane ključeve ka korisniku i sertifikatu
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('certificate_id')->constrained('certificates')->onDelete('cascade');

            // 📜 Status zahteva (pending, approved, issued, rejected)
            $table->string('status')->default('pending');

            // 🌐 Token URI (IPFS ili link ka metapodacima)
            $table->string('token_uri')->nullable();

            // 🔗 Hash blockchain transakcije za izdavanje
            $table->string('blockchain_tx_hash')->nullable();

            // 🔢 ID zahteva na blockchainu (ako se koristi)
            $table->unsignedBigInteger('blockchain_request_id')->nullable();

            // 📅 Standardni Laravel timestampovi
            $table->timestamps();
        });
    }

    /**
     * Briše tabelu ako se migracija vrati nazad.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
